<?php

class SAEApi
{
    private $url = 'https://sae.sumed-store.com/api-sae/';
    private $token = 'SUMED_2026_PRODUCCION';

 private function request($endpoint, $method = 'GET', $payload = null)
    {
        $ch = curl_init($this->url . $endpoint);
        $headers = [
            'Authorization: Bearer ' . $this->token,
            'Accept: application/json'
        ];

        if ($method !== 'GET') {
            $headers[] = 'Content-Type: application/json';
        }

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => $headers
        ]);

        if ($method !== 'GET') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        }

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            throw new Exception('Error API SAE: ' . curl_error($ch));
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $data = json_decode($response, true);

        if ($httpCode != 200) {
            throw new Exception('API respondió HTTP ' . $httpCode . ': ' . $response);
        }

        return $data;
    }

    public function backOrders()
    {
        return $this->request('back_order.php');
    }

    public function ordenesCompraItems($params = [])
    {
        $query = $params ? '?' . http_build_query($params) : '';

        return $this->request('ordenes_compra_items.php' . $query);
    }

    public function almacenes()
        {
            return $this->request('almacenes.php');
        }

        public function clientes()
        {
            return $this->request('clientes.php');
        }

        public function recepciones($fechaInicio, $fechaFinal)
        {
            return $this->request('recepciones.php?' . http_build_query([
                'f_inicio' => $fechaInicio,
                'f_final' => $fechaFinal,
            ]));
        }

        public function multialmacen($cveAlm)
        {
            return $this->request('multialmacen.php?cve_alm=' . urlencode($cveAlm));
        }
        public function productos($q = '', $limit = null)
        {
            $params = [];

            if ($q !== '') {
                $params['q'] = $q;
            }

            if ($limit !== null) {
                $params['limit'] = $limit;
            }

            $query = $params ? '?' . http_build_query($params) : '';

            return $this->request('productos.php' . $query);
        }

        public function lotesDetalle($cveArt)
        {
            return $this->request('lotes_detalle.php?id=' . urlencode($cveArt));
        }

        public function altaMultialmacen($skus, $almacenes)
        {
            return $this->request('alta_multialmacen.php', 'POST', [
                'skus' => $skus,
                'almacenes' => $almacenes,
            ]);
        }

}

