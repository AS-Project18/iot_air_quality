<?php

namespace App\Filters;

use App\Models\DeviceModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ApiKeyFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $apiKey = $request->getHeaderLine('X-API-KEY');

        if (empty($apiKey)) {
            return $this->unauthorized();
        }

        $deviceModel = new DeviceModel();
        $device      = $deviceModel->findByApiKey($apiKey);

        if ($device === null) {
            return $this->unauthorized();
        }

        // Simpan data device ke request agar bisa diakses controller
        $request->device = $device;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak diperlukan
    }

    private function unauthorized(): ResponseInterface
    {
        $response = service('response');
        $response->setStatusCode(401);
        $response->setJSON([
            'status'  => false,
            'message' => 'API key tidak valid',
        ]);

        return $response;
    }
}
