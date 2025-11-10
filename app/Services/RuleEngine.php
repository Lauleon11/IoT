<?php

namespace App\Services;

use App\Models\Plantilla;

class RuleEngine
{
    /**
     * Evalúa reglas de una plantilla contra una telemetría.
     * Devuelve un arreglo de alertas disparadas.
     * Formato condicion soportado: { metric: string, gt|lt|eq?: number, between?: [min,max] }
     * accion: { type: 'notify', severity?: 'warning'|'critical', message?: string }
     */
    public static function evaluate(Plantilla $plantilla, string $metricKey, $value): array
    {
        $alerts = [];
        $numeric = is_numeric($value) ? floatval($value) : null;
        foreach ($plantilla->reglas()->where('enabled', true)->get() as $rule) {
            $cond = $rule->condicion ?? [];
            if (($cond['metric'] ?? null) !== $metricKey) {
                continue;
            }
            $ok = false;
            if ($numeric !== null) {
                if (isset($cond['gt']) && $numeric > floatval($cond['gt'])) { $ok = true; }
                if (isset($cond['lt']) && $numeric < floatval($cond['lt'])) { $ok = true; }
                if (isset($cond['eq']) && $numeric == floatval($cond['eq'])) { $ok = true; }
                if (isset($cond['between']) && is_array($cond['between']) && count($cond['between']) === 2) {
                    $min = floatval($cond['between'][0]); $max = floatval($cond['between'][1]);
                    if ($numeric >= $min && $numeric <= $max) { $ok = true; }
                }
            } else {
                // Igualdad para strings/boolean
                if (isset($cond['eq']) && (string)$value === (string)$cond['eq']) { $ok = true; }
            }
            if ($ok) {
                $action = $rule->accion ?? [];
                $alerts[] = [
                    'rule' => $rule->nombre,
                    'severity' => $action['severity'] ?? 'warning',
                    'message' => $action['message'] ?? ('Regla disparada: '.$rule->nombre),
                ];
            }
        }
        return $alerts;
    }
}