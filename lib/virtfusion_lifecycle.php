<?php

trait VirtfusionModLifecycle
{
    private function serviceRow($service, $package)
    {
        // Never redirect an existing binding to another panel on lookup failure.
        $id = !empty($service->module_row_id) ? $service->module_row_id : ($package->module_row ?? null);
        if (empty($id)) {
            return $this->getModuleRow();
        }
        $row = $this->getModuleRow($id);
        return (int) ($row->id ?? 0) === (int) $id ? $row : null;
    }

    private function submitLifecycle($action, $package, $service)
    {
        if ($this->isTrafficBlockPackage($package)) {
            return true;
        }
        $row = $this->serviceRow($service, $package);
        $fields = $this->normalizeLegacyServiceFields($this->serviceFieldsToObject($service->fields ?? []));
        $id = $fields->virtfusion_server_id ?? null;
        if (!$row || !filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            $this->Input->setErrors(['api' => ['response' => Language::_(
                $row ? 'VirtfusionDirectProvisioningMod.!error.server_id.valid'
                    : 'VirtfusionDirectProvisioningMod.!error.module_row.missing',
                true
            )]]);
            return null;
        }

        try {
            $api = $this->getServerApiFromRow($row);
            $request = $api->{$action}($id, []);
            $accepted = $this->apiRequestSucceeded($request, [204]);
            if (!$accepted && $action !== 'cancel' && $this->apiRequestSucceeded($request, [409])) {
                // An unsuspend conflict may also mean that a scheduled suspend has failed.
                $body = json_decode((string) ($request['response'] ?? ''));
                $expected = $action === 'suspend';
                $message = $expected ? 'server already suspended' : 'server not suspended';
                if (strtolower(trim((string) ($body->msg ?? ''))) === $message) {
                    $check = $api->get($id);
                    $server = json_decode((string) ($check['response'] ?? ''))->data ?? null;
                    $accepted = $this->apiRequestSucceeded($check, [200])
                        && (int) ($server->id ?? 0) === (int) $id
                        && ($server->suspended ?? null) === $expected;
                }
            }
            $this->log($row->meta->hostname . '| ' . $action, $this->httpSummary($request)
                . '; server=' . (int) $id, 'output', $accepted);
            if ($accepted) {
                return true;
            }
            // Blesta owns the failure counter and decides which services remain eligible.
            $this->Input->setErrors(['api' => ['response' => $this->apiErrorMessage($request)]]);
        } catch (\Throwable $e) {
            $this->setModuleActionException($row, $action . ' exception', $e);
        }
        return null;
    }
}
