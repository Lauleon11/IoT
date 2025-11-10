<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\{Dispositivo, DatoTelemetria};
use Carbon\Carbon;

class MqttTelemetryListener extends Command
{
    protected $signature = 'iot:mqtt-listen';
    protected $description = 'Escucha telemetrías vía MQTT en iot/{dispositivo_id}/telemetria';

    public function handle(): int
    {
        if (!class_exists('PhpMqtt\\Client\\MqttClient')) {
            $this->error('Cliente MQTT no disponible. Instala php-mqtt/client: composer require php-mqtt/client');
            return self::FAILURE;
        }

        $host = env('MQTT_HOST', '127.0.0.1');
        $port = (int) env('MQTT_PORT', 1883);
        $clientId = env('MQTT_CLIENT_ID', 'iot-laravel-listener');
        $username = env('MQTT_USERNAME');
        $password = env('MQTT_PASSWORD');
        $topicBase = rtrim(env('MQTT_TOPIC_BASE', 'iot'), '/');

        $client = new \PhpMqtt\Client\MqttClient($host, $port, $clientId);
        $connectionSettings = (new \PhpMqtt\Client\ConnectionSettings())
            ->setUsername($username)
            ->setPassword($password)
            ->setKeepAliveInterval(60);

        $this->info("Conectando a MQTT {$host}:{$port}...");
        $client->connect($connectionSettings, true);

        $topic = $topicBase.'/+\/telemetria'; // iot/+/telemetria
        $this->info("Suscribiendo a topic: {$topic}");

        $client->subscribe($topic, function (string $topic, string $message) {
            // Topic esperado: iot/{dispositivo_id}/telemetria
            $parts = explode('/', $topic);
            $deviceId = $parts[1] ?? null;
            if (!$deviceId || !ctype_digit($deviceId)) {
                $this->warn("Topic no coincide: {$topic}");
                return;
            }
            $payload = json_decode($message, true);
            if (!is_array($payload)) {
                $this->warn('Mensaje no es JSON');
                return;
            }
            $metric = $payload['metric_key'] ?? null;
            $value = $payload['value'] ?? null;
            $recordedAt = isset($payload['recorded_at']) ? Carbon::parse($payload['recorded_at']) : Carbon::now();
            $extra = $payload['payload'] ?? null;
            try {
                $device = Dispositivo::findOrFail((int)$deviceId);
                DatoTelemetria::create([
                    'dispositivo_id' => $device->id,
                    'metric_key' => (string)$metric,
                    'value' => is_array($value) ? json_encode($value) : (string)$value,
                    'recorded_at' => $recordedAt,
                    'payload' => is_array($extra) ? $extra : null,
                ]);
                $this->info("Telemetría guardada dispositivo {$deviceId}: {$metric}");
            } catch (\Throwable $e) {
                $this->error('Error guardando telemetría: '.$e->getMessage());
            }
        }, 0);

        $this->info('Esperando mensajes... Ctrl+C para salir');
        $client->loop(true);
        $client->disconnect();
        return self::SUCCESS;
    }
}