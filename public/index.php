<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Slim\Views\Twig;
use Slim\Views\TwigMiddleware;
use App\Models\Employee;
use Slim\Factory\AppFactory;
use App\Services\AppointmentService;
use App\Services\CustomerService;
use App\Services\ServiceService;
use App\Services\EmployeeService;
use App\Services\BillingService;

session_start();

$twig = Twig::create(__DIR__.'/../templates', ['cache' => False]);

$authMiddleware = function ($request, $handler) {
    // 🔒 Proteção de rota
    if (!isset($_SESSION['user'])) {
        $response = new \Slim\Psr7\Response();
        return $response
            ->withHeader('Location', '/')
            ->withStatus(302);
    }

    return $handler->handle($request);
};


$app = AppFactory::create();

$app->setBasePath('/app-pip-barber/public'); // 👈 ESSA LINHA

$app->addErrorMiddleware(true, true, true);

$app->add(TwigMiddleware::create($app, $twig));


$app->get('/', function ($request, $response) use ($twig) {
    if (isset($_SESSION['user'])) {
        return $response
            ->withHeader('Location', '/dashboard')
            ->withStatus(302);
    }
   
    return $twig-> render($response,'login.twig', [
        "base_url"=> 'http://localhost/app-pip-barber/public'        
    ]);
});

$app->get('/dashboard', function ($request, $response) use ($twig) {
    $appointment = new AppointmentService();
    $customer = new CustomerService();
         
    return $twig-> render($response,'dashboard.twig', [
        "appointmentsCurrentMonth" => $appointment->countAppointmentsCurrentMonth(), 
        "countCustomer" => $customer->countCustomers(),
        "appointmentsMonthCompleted" => $appointment->appointmentsCompletedCurrentMonth(), 
        "user" => $_SESSION['user']['username'], // 👈 agora dinâmico
        "base_url"=> 'http://localhost/app-pip-barber/public'
        
    ]);
})->add($authMiddleware);

$app->get('/atendimento', function ($request, $response) use ($twig) {  
    $appointment = new AppointmentService();

    // var_dump($appointment->listAllAppointments());
    
    return $twig-> render($response,'atendimento.twig', [
        "appointments"=> $appointment->listAllAppointments(),
        "base_url"=> 'http://localhost/app-pip-barber/public'
        
    ]);
})->add($authMiddleware);

$app->get('/agenda', function ($request, $response) use ($twig) {   
    return $twig-> render($response,'agenda.twig', [
        "base_url"=> 'http://localhost/app-pip-barber/public'        
    ]);
})->add($authMiddleware);


$app->get('/bolinha', function($request, $response) use ($twig) {
    $raiz = sqrt(30);
    $billing = new BillingService();
    return $twig-> render($response,'bolinha.twig', [
        "raiz" => $raiz,
        "billings" => $billing->totalBillingCurrentMonth(),
        "base_url"=> 'http://localhost/app-pip-barber/public'        
    ]);
});


$app->get('/appointments', function ($request, $response) {
  
    $obj = new AppointmentService(); 
    $result = $obj->listAppointments();

    // Garante que sempre retornaremos um ARRAY de objetos
    // Se result for um único objeto (array associativo), envolvemos em colchetes []
    $appointmentsList = is_array($result) && isset($result['date']) ? [$result] : $result;
    
    // Se o metodo retornar vazio ou null, garantimos que seja um array vazio
    if (!is_array($appointmentsList)) {
        $appointmentsList = [];
    }

    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(json_encode($appointmentsList));

    return $response;
});

$app->put('/appointments/{id}/finish', function ($request, $response, $args) {

    $id = $args['id'];

    $appointmentService = new AppointmentService();

    $appointmentService->finishAppointment($id);

    $payload = json_encode([
        "status" => "success",
        "message" => "Atendimento finalizado"
    ]);

    $response->getBody()->write($payload);

    return $response->withHeader('Content-Type', 'application/json');
});

$app->delete('/appointments/{id}', function ($request, $response, $args) {

    $id = $args['id'];

    $service = new \App\Services\AppointmentService();
    $service->deleteAppointment($id);

    $response->getBody()->write(json_encode([
        "success" => true
    ]));

    return $response->withHeader('Content-Type', 'application/json');
});

$app->post('/appointments', function ($request, $response) {

    $data = json_decode($request->getBody()->getContents(), true);

    $service = new AppointmentService();

    $service->createAppointment(
        $data['id_customer'],
        $data['id_employee'],
        $data['id_service'],
        $data['day_appointment'],
        $data['time_appointment'],
        $data['value_service']
    );

    $response->getBody()->write(json_encode([
        "success" => true
    ]));

    return $response->withHeader('Content-Type', 'application/json');
});

$app->get('/customers', function ($request, $response) {

    $service = new CustomerService();
    $customers = $service->listCustomers();

    $response->getBody()->write(json_encode($customers));

    return $response->withHeader('Content-Type', 'application/json');
});

$app->get('/employees', function ($request, $response) {

    $service = new EmployeeService();
    $employees = $service->listEmployees();

    $response->getBody()->write(json_encode($employees));

    return $response->withHeader('Content-Type', 'application/json');
});

$app->get('/services', function ($request, $response) {

    $service = new ServiceService();
    $services = $service->listServices();

    $response->getBody()->write(json_encode($services));

    return $response->withHeader('Content-Type', 'application/json');
});

$app->post('/billing', function ($request, $response) {

    $data = json_decode($request->getBody()->getContents(), true);   

    $idAppointment = (int) ($data['id_appointment'] ?? 0);
    $paymentMethod = $data['payment_method'];
    $valueService = $data['value_service'];
    $amountReceived = $data['amount_received'];
    $change = $data['change'];

    $billingService = new BillingService();

    $billing = $billingService->getByAppointment($idAppointment);
    if ($billing) {
        $payload = [
            "success" => false,
            "message" => "Atendimento já faturado"
        ];
    } else {
        // 🔹 Atualiza status do atendimento
        $appointmentService = new AppointmentService();
        $appointmentService->finishAppointment($idAppointment);

        // 🔹 Cria faturamento
        $billingService->create(
            $idAppointment,
            $paymentMethod,
            $valueService,
            $amountReceived,
            $change
        );

        $payload = [
            "success" => true,
            "message" => "Atendimento faturado com sucesso!"
        ];
    }    
 
    $response->getBody()->write(json_encode($payload));

    return $response
        ->withHeader('Content-Type', 'application/json');
});


$app->post('/login', function ($request, $response) {

    $data = json_decode($request->getBody()->getContents(), true); 

    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';

    // validação simples
    if ($username === 'admin' && $password === 'admin') {

        $_SESSION['user'] = [
            'username' => $username
        ];

        $payload = [
            "success" => true,
            "message" => "Usuário valido sessão criada"
        ];

    } else {
        $payload = [
            "success" => false,
            "message" => "Usuário ou senha inválidos"
        ];
    }

    $response->getBody()->write(json_encode($payload));

    return $response
        ->withHeader('Content-Type', 'application/json');
});

$app->get('/logout', function ($request, $response) {
    // Limpa todas as variáveis de sessão
    $_SESSION = [];

    // Destroi a sessão
    session_destroy();

    // Redireciona para login
    return $response
        ->withHeader('Location', '/')
        ->withStatus(302);
});













$app->run();
