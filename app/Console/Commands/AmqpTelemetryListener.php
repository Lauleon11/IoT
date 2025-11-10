<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\{Dispositivo, DatoTelemetria};
use PhpAmqpLib\Connection\AMQPStreamConnection;
use Carbon\Carbon;

class AmqpTelemetryListener extends Command
{
    protected $signature = 'iot:amqp-listen';
    protected $description = 'Escucha telemetrías vía AMQP (RabbitMQ) en la cola configurada';

    public function handle(): int
    {
        if (!class_exists(AMQPStreamConnection::class)) {
            $this->error('Cliente AMQP no disponible. Instala php-amqplib/php-amqplib: composer require php-amqplib/php-amqplib');
            return self::FAILURE;
        }

        $host = env('AMQP_HOST', '127.0.0.1');
        $port = (int) env('AMQP_PORT', 5672);
        $user = env('AMQP_USER', 'guest');
        $pass = env('AMQP_PASSWORD', 'guest');
        $vhost = env('AMQP_VHOST', '/');
        $queue = env('AMQP_QUEUE', 'iot.telemetria');

        $this->info("Conectando a AMQP {$host}:{$port} vhost {$vhost}...");
        $conn = new AMQPStreamConnection($host, $port, $user, $pass, $vhost);
        $ch = $conn->channel();
        $ch->queue_declare($queue, false, true, false, false);

        $this->info("Esperando mensajes en cola: {$queue}");
        $callback = function ($msg) {
            $body = $msg->body;
            $data = json_decode($body, true);
            if (!is_array($data)) {
                $this->warn('Mensaje no es JSON');
                $msg->ack();
                return;
            }
            $deviceId = $data['deviceId'] ?? $data['dispositivo_id'] ?? null;
            $metric = $data['metric_key'] ?? null;
            $value = $data['value'] ?? null;
            $recordedAt = isset($data['recorded_at']) ? Carbon::parse($data['recorded_at']) : Carbon::now();
            $extra = $data['payload'] ?? null;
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
            $msg->ack();
        };

        $ch->basic_qos(null, 1, null);
        $ch->basic_consume($queue, '', false, false, false, false, $callback);

        while ($ch->is_consuming()) {
            $ch->wait();
        }
        $ch->close();
        $conn->close();
        return self::SUCCESS;
    }
}