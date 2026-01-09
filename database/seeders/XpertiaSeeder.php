<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Personnel;
use App\Models\Project;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class XpertiaSeeder extends Seeder
{
    public function run(): void
    {
        // Clients
        $clients = [
            ['id' => 1, 'name' => 'Juan Pérez', 'contact_person' => 'Juan Pérez', 'email' => 'juan.perez@techcorp.com', 'phone' => '+591 70123456', 'company' => 'TechCorp S.A.', 'address' => 'Av. Arce 2345, La Paz'],
            ['id' => 2, 'name' => 'María González', 'contact_person' => 'María González', 'email' => 'maria@innovasoft.com', 'phone' => '+591 71234567', 'company' => 'InnovaSoft Ltda.', 'address' => 'Calle 21 de Calacoto, La Paz'],
            ['id' => 3, 'name' => 'Carlos Mamani', 'contact_person' => 'Carlos Mamani', 'email' => 'carlos@digitalbolivia.com', 'phone' => '+591 72345678', 'company' => 'Digital Bolivia', 'address' => 'Zona Sur, La Paz'],
            ['id' => 4, 'name' => 'Ana Torres', 'contact_person' => 'Ana Torres', 'email' => 'ana.torres@ecommerce.bo', 'phone' => '+591 73456789', 'company' => 'E-Commerce Bolivia', 'address' => 'Sopocachi, La Paz'],
            ['id' => 5, 'name' => 'Roberto Silva', 'contact_person' => 'Roberto Silva', 'email' => 'roberto@startuplab.bo', 'phone' => '+591 74567890', 'company' => 'StartupLab', 'address' => 'Obrajes, La Paz'],
        ];

        foreach ($clients as $client) {
            Client::create($client);
        }

        // Personnel
        $staff = [
            ['id' => 1, 'name' => 'Diego Vargas', 'email' => 'diego.vargas@xpertia.com', 'position' => 'Full Stack Developer', 'phone' => '+591 60111111', 'status' => 'active'],
            ['id' => 2, 'name' => 'Laura Mendoza', 'email' => 'laura.mendoza@xpertia.com', 'position' => 'Frontend Developer', 'phone' => '+591 60222222', 'status' => 'active'],
            ['id' => 3, 'name' => 'Miguel Quispe', 'email' => 'miguel.quispe@xpertia.com', 'position' => 'Backend Developer', 'phone' => '+591 60333333', 'status' => 'active'],
            ['id' => 4, 'name' => 'Sofia Rojas', 'email' => 'sofia.rojas@xpertia.com', 'position' => 'UI/UX Designer', 'phone' => '+591 60444444', 'status' => 'active'],
            ['id' => 5, 'name' => 'Fernando Cruz', 'email' => 'fernando.cruz@xpertia.com', 'position' => 'Project Manager', 'phone' => '+591 60555555', 'status' => 'active'],
            ['id' => 6, 'name' => 'Gabriela Flores', 'email' => 'gabriela.flores@xpertia.com', 'position' => 'QA Tester', 'phone' => '+591 60666666', 'status' => 'active'],
            ['id' => 7, 'name' => 'Andrés Morales', 'email' => 'andres.morales@xpertia.com', 'position' => 'DevOps Engineer', 'phone' => '+591 60777777', 'status' => 'active'],
            ['id' => 8, 'name' => 'Valentina Paz', 'email' => 'valentina.paz@xpertia.com', 'position' => 'Data Analyst', 'phone' => '+591 60888888', 'status' => 'active'],
        ];

        foreach ($staff as $s) {
            Personnel::create($s);
        }

        // Projects
        $projects = [
            [
                'id' => 1,
                'name' => 'Sistema de Gestión Empresarial',
                'type' => 'Desarrollo',
                'description' => 'Desarrollo de ERP completo para gestión de inventarios, ventas, compras y contabilidad.',
                'client_id' => 1,
                'status' => 'development',
                'start_date' => '2025-01-15',
                'end_date' => '2025-07-30',
                'budget' => 85000.00,
                'observations' => 'Cliente requiere integración con sistema contable existente. Reuniones semanales los lunes.'
            ],
            [
                'id' => 2,
                'name' => 'Aplicación Móvil de Delivery',
                'type' => 'Desarrollo',
                'description' => 'App móvil para iOS y Android con sistema de pedidos en tiempo real y tracking GPS.',
                'client_id' => 2,
                'status' => 'planning',
                'start_date' => '2025-02-01',
                'end_date' => '2025-08-15',
                'budget' => 65000.00,
                'observations' => 'Pendiente definición de pasarela de pagos. Cliente prefiere React Native.'
            ],
            [
                'id' => 3,
                'name' => 'Portal Web Corporativo',
                'type' => 'Desarrollo',
                'description' => 'Sitio web institucional con CMS, blog, galería y formularios de contacto.',
                'client_id' => 3,
                'status' => 'testing',
                'start_date' => '2024-11-01',
                'end_date' => '2025-01-31',
                'budget' => 25000.00,
                'observations' => 'En fase de pruebas finales. Pendiente aprobación de contenidos por parte del cliente.'
            ],
            [
                'id' => 4,
                'name' => 'E-Commerce Multitienda',
                'type' => 'Desarrollo',
                'description' => 'Plataforma de comercio electrónico con múltiples vendedores, carrito y pagos online.',
                'client_id' => 4,
                'status' => 'development',
                'start_date' => '2024-12-01',
                'end_date' => '2025-05-30',
                'budget' => 95000.00,
                'observations' => 'Integración con QR de bancos bolivianos. Sistema de comisiones por venta.'
            ],
            [
                'id' => 5,
                'name' => 'Dashboard de Analytics',
                'type' => 'Desarrollo',
                'description' => 'Panel de control con visualización de datos en tiempo real y reportes personalizados.',
                'client_id' => 5,
                'status' => 'completed',
                'start_date' => '2024-09-01',
                'end_date' => '2024-12-15',
                'budget' => 45000.00,
                'observations' => 'Proyecto completado exitosamente. Cliente muy satisfecho. Posible fase 2 en marzo.'
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }

        // Project Personnel assignments
        $assignments = [
            ['project_id' => 1, 'personnel_id' => 5, 'role' => 'Project Manager'],
            ['project_id' => 1, 'personnel_id' => 1, 'role' => 'Lead Developer'],
            ['project_id' => 1, 'personnel_id' => 3, 'role' => 'Backend Developer'],
            ['project_id' => 1, 'personnel_id' => 2, 'role' => 'Frontend Developer'],
            ['project_id' => 1, 'personnel_id' => 6, 'role' => 'QA Tester'],

            ['project_id' => 2, 'personnel_id' => 5, 'role' => 'Project Manager'],
            ['project_id' => 2, 'personnel_id' => 1, 'role' => 'Mobile Developer'],
            ['project_id' => 2, 'personnel_id' => 4, 'role' => 'UI/UX Designer'],

            ['project_id' => 3, 'personnel_id' => 2, 'role' => 'Frontend Developer'],
            ['project_id' => 3, 'personnel_id' => 4, 'role' => 'UI/UX Designer'],
            ['project_id' => 3, 'personnel_id' => 6, 'role' => 'QA Tester'],

            ['project_id' => 4, 'personnel_id' => 5, 'role' => 'Project Manager'],
            ['project_id' => 4, 'personnel_id' => 1, 'role' => 'Full Stack Developer'],
            ['project_id' => 4, 'personnel_id' => 3, 'role' => 'Backend Developer'],
            ['project_id' => 4, 'personnel_id' => 2, 'role' => 'Frontend Developer'],
            ['project_id' => 4, 'personnel_id' => 7, 'role' => 'DevOps Engineer'],
            ['project_id' => 4, 'personnel_id' => 6, 'role' => 'QA Tester'],

            ['project_id' => 5, 'personnel_id' => 1, 'role' => 'Lead Developer'],
            ['project_id' => 5, 'personnel_id' => 8, 'role' => 'Data Analyst'],
            ['project_id' => 5, 'personnel_id' => 4, 'role' => 'UI/UX Designer'],
        ];

        foreach ($assignments as $a) {
            DB::table('project_personnel')->insert([
                'project_id' => $a['project_id'],
                'personnel_id' => $a['personnel_id'],
                'role' => $a['role'],
                'assigned_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Contacts
        $contacts = [
            ['name' => 'Juan Pérez', 'email' => 'juan@example.com', 'service' => 'consultoria', 'message' => 'Me interesa una consultoría para mi empresa de tecnología.', 'status' => 'new'],
            ['name' => 'María García', 'email' => 'maria@example.com', 'service' => 'desarrollo', 'message' => 'Necesito desarrollar una aplicación web para mi negocio.', 'status' => 'read'],
            ['name' => 'Carlos López', 'email' => 'carlos@example.com', 'service' => 'ia', 'message' => 'Quiero implementar IA en mi empresa.', 'status' => 'new'],
            ['name' => 'Ana Martínez', 'email' => 'ana@example.com', 'service' => 'marketing', 'message' => 'Necesito ayuda con marketing digital.', 'status' => 'replied'],
            ['name' => 'Luis Rodríguez', 'email' => 'luis@example.com', 'service' => 'diseno', 'message' => 'Busco rediseñar mi sitio web.', 'status' => 'new'],
        ];

        foreach ($contacts as $contact) {
            Contact::create($contact);
        }
    }
}
