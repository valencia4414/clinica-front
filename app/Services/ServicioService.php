<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class ServicioService
{
    protected Client $client;
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(env('API_BASE_URL', 'http://localhost:5216'), '/');
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'timeout'  => 10,
            'headers'  => [
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ],
            // Deshabilitar verificación SSL en desarrollo local
            'verify' => false,
        ]);
    }

    /**
     * Obtiene todos los servicios desde la API.
     * GET /Servicios
     */
    public function getAll(): array
    {
        try {
            $response = $this->client->get('/Servicios');
            return json_decode($response->getBody()->getContents(), true) ?? [];
        } catch (RequestException $e) {
            Log::error('ServicioService::getAll - ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene un servicio por ID buscando en la lista completa.
     * La API no tiene endpoint GET /Servicios/{id}, se filtra localmente.
     */
    public function getById(int $id): ?array
    {
        try {
            $servicios = $this->getAll();
            foreach ($servicios as $servicio) {
                if (isset($servicio['id']) && (int)$servicio['id'] === $id) {
                    return $servicio;
                }
            }
            return null;
        } catch (\Exception $e) {
            Log::error("ServicioService::getById({$id}) - " . $e->getMessage());
            return null;
        }
    }

    /**
     * Crea un nuevo servicio.
     * POST /Servicios
     */
    public function create(array $data): array
    {
        try {
            $response = $this->client->post('/Servicios', [
                'json' => $data,
            ]);
            return [
                'success' => true,
                'data'    => json_decode($response->getBody()->getContents(), true),
                'status'  => $response->getStatusCode(),
            ];
        } catch (RequestException $e) {
            $body = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();
            Log::error('ServicioService::create - ' . $body);
            return [
                'success' => false,
                'message' => $this->parseError($body),
                'status'  => $e->hasResponse() ? $e->getResponse()->getStatusCode() : 500,
            ];
        }
    }

    /**
     * Actualiza un servicio existente.
     * PATCH /Servicios  (la API recibe el ID dentro del body)
     */
    public function update(int $id, array $data): array
    {
        try {
            // La API usa PATCH y recibe el id dentro del body
            $data['id'] = $id;
            $response = $this->client->patch('/Servicios', [
                'json' => $data,
            ]);
            return [
                'success' => true,
                'data'    => json_decode($response->getBody()->getContents(), true),
                'status'  => $response->getStatusCode(),
            ];
        } catch (RequestException $e) {
            $body = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();
            Log::error("ServicioService::update({$id}) - " . $body);
            return [
                'success' => false,
                'message' => $this->parseError($body),
                'status'  => $e->hasResponse() ? $e->getResponse()->getStatusCode() : 500,
            ];
        }
    }

    /**
     * Elimina un servicio por ID.
     * DELETE /Servicios/{id}
     */
    public function delete(int $id): array
    {
        try {
            $response = $this->client->delete("/Servicios/{$id}");
            return [
                'success' => true,
                'status'  => $response->getStatusCode(),
            ];
        } catch (RequestException $e) {
            $body = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();
            Log::error("ServicioService::delete({$id}) - " . $body);
            return [
                'success' => false,
                'message' => $this->parseError($body),
                'status'  => $e->hasResponse() ? $e->getResponse()->getStatusCode() : 500,
            ];
        }
    }

    private function parseError(string $body): string
    {
        $decoded = json_decode($body, true);
        if (is_array($decoded)) {
            return $decoded['message'] ?? $decoded['title'] ?? $body;
        }
        return $body ?: 'Error de conexión con el servidor.';
    }
}