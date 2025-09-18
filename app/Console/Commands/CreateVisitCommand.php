<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Visit;
use Illuminate\Support\Facades\Validator;
use function Laravel\Prompts\text;
use function Laravel\Prompts\password;
use function Laravel\Prompts\confirm;
use function Laravel\Prompts\error;
use function Laravel\Prompts\info;
use function Laravel\Prompts\select;

class CreateVisitCommand extends Command
{
    protected $signature = 'visit:create';
    protected $description = 'Crear una nueva visita interactivamente';

    public function handle()
    {
        $this->info('🎯 Crear Nueva Visita');
        $this->info('=====================');

        // Solicitar datos
        $name = text(
            label: 'Nombre del cliente',
            placeholder: 'Ej: Juan Pérez',
            required: true,
            validate: fn ($value) => $this->validateInput('name', $value, ['required', 'string', 'max:255'])
        );

        $email = text(
            label: 'Correo electrónico',
            placeholder: 'Ej: juan@example.com',
            required: true,
            validate: fn ($value) => $this->validateInput('email', $value, ['required', 'email', 'max:255'])
        );

        $this->info('');
        $this->info('📍 Coordenadas de la visita');
        $this->info('---------------------------');

        // Opción para usar coordenadas predefinidas o personalizadas
        $coordinateOption = select(
            label: '¿Cómo quieres ingresar las coordenadas?',
            options: [
                'predefined' => 'Usar ubicaciones predefinidas',
                'custom' => 'Ingresar coordenadas manualmente'
            ],
            default: 'predefined'
        );

        if ($coordinateOption === 'predefined') {
            $location = select(
                label: 'Selecciona una ubicación',
                options: [
                    'cdmx' => 'Ciudad de México (19.4326, -99.1332)',
                    'monterrey' => 'Monterrey (25.6866, -100.3161)',
                    'guadalajara' => 'Guadalajara (20.6597, -103.3496)',
                    'cancun' => 'Cancún (21.1619, -86.8515)'
                ],
                default: 'cdmx'
            );

            $coordinates = $this->getPredefinedCoordinates($location);
            $latitude = $coordinates['latitude'];
            $longitude = $coordinates['longitude'];

        } else {
            $latitude = text(
                label: 'Latitud',
                placeholder: 'Ej: 19.4326077',
                required: true,
                validate: fn ($value) => $this->validateInput('latitude', $value, ['required', 'numeric', 'between:-90,90'])
            );

            $longitude = text(
                label: 'Longitud',
                placeholder: 'Ej: -99.133208',
                required: true,
                validate: fn ($value) => $this->validateInput('longitude', $value, ['required', 'numeric', 'between:-180,180'])
            );
        }

        $this->info('');
        $this->info('📋 Resumen de la visita:');
        $this->info('Nombre: ' . $name);
        $this->info('Email: ' . $email);
        $this->info('Latitud: ' . $latitude);
        $this->info('Longitud: ' . $longitude);
        $this->info('');

        // Confirmar creación
        if (confirm('¿Crear esta visita?', default: true)) {
            try {
                $visit = Visit::create([
                    'name' => $name,
                    'email' => $email,
                    'latitude' => $latitude,
                    'longitude' => $longitude
                ]);

                $this->info('✅ ¡Visita creada exitosamente!');
                $this->info('ID: ' . $visit->id);
                $this->info('Creado: ' . $visit->created_at->format('d/m/Y H:i:s'));

            } catch (\Exception $e) {
                error('❌ Error al crear la visita: ' . $e->getMessage());
                return 1;
            }
        } else {
            $this->info('❌ Creación cancelada');
        }

        return 0;
    }

    private function validateInput($field, $value, $rules)
    {
        $validator = Validator::make([$field => $value], [$field => $rules]);

        if ($validator->fails()) {
            return $validator->errors()->first($field);
        }

        return null;
    }

    private function getPredefinedCoordinates($location)
    {
        $locations = [
            'cdmx' => ['latitude' => 19.4326077, 'longitude' => -99.133208],
            'monterrey' => ['latitude' => 25.6866, 'longitude' => -100.3161],
            'guadalajara' => ['latitude' => 20.6597, 'longitude' => -103.3496],
            'cancun' => ['latitude' => 21.1619, 'longitude' => -86.8515]
        ];

        return $locations[$location] ?? $locations['cdmx'];
    }
}
