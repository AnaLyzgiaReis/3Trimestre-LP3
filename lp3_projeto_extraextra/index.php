<?php
// Autoload simples de controllers e models
spl_autoload_register(function ($class_name) {
    if (file_exists(__DIR__ . '/controllers/' . $class_name . '.php')) {
        require_once __DIR__ . '/controllers/' . $class_name . '.php';
    } elseif (file_exists(__DIR__ . '/models/' . $class_name . '.php')) {
        require_once __DIR__ . '/models/' . $class_name . '.php';
    }
});

// Captura a rota acessada na URL
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove o prefixo da subpasta '/lp3_projeto' da URI
$basePath = '/lp3_projeto';
if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

// Garante que a barra inicial exista caso a URI fique vazia (acesso a /lp3_projeto ou /lp3_projeto/)
if (empty($uri)) {
    $uri = '/';
}

// Tabela de Roteamento (Mapeamento de Rotas)
$rotas = [
    '/'                                    => ['controller' => 'HomeController',    'metodo' => 'index'],
    '/empresa'                             => ['controller' => 'HomeController',    'metodo' => 'sobre'],
    '/usuarios'                            => ['controller' => 'UsuarioController',    'metodo' => 'index'],
    '/usuarios/adicionar'                  => ['controller' => 'UsuarioController',    'metodo' => 'adicionar'],
    '/usuarios/editar'                     => ['controller' => 'UsuarioController',    'metodo' => 'editar'],
    '/usuarios/excluir'                    => ['controller' => 'UsuarioController',    'metodo' => 'excluir'],
'/emprestimos'             => ['controller' => 'EmprestimoController', 'metodo' => 'index'],
'/emprestimos/adicionar'   => ['controller' => 'EmprestimoController', 'metodo' => 'adicionar'],
'/emprestimos/editar'      => ['controller' => 'EmprestimoController', 'metodo' => 'editar'],
'/emprestimos/excluir'     => ['controller' => 'EmprestimoController', 'metodo' => 'excluir'],
'/consultas'             => ['controller' => 'ConsultaController', 'metodo' => 'index'],
'/consultas/adicionar'   => ['controller' => 'ConsultaController', 'metodo' => 'adicionar'],
'/consultas/editar'      => ['controller' => 'ConsultaController', 'metodo' => 'editar'],
'/consultas/excluir'     => ['controller' => 'ConsultaController', 'metodo' => 'excluir'],
'/reservas'             => ['controller' => 'ReservaController', 'metodo' => 'index'],
'/reservas/adicionar'   => ['controller' => 'ReservaController', 'metodo' => 'adicionar'],
'/reservas/editar'      => ['controller' => 'ReservaController', 'metodo' => 'editar'],
'/reservas/excluir'     => ['controller' => 'ReservaController', 'metodo' => 'excluir'],
'/despesas'             => ['controller' => 'DespesaController', 'metodo' => 'index'],
'/despesas/adicionar'   => ['controller' => 'DespesaController', 'metodo' => 'adicionar'],
'/despesas/editar'      => ['controller' => 'DespesaController', 'metodo' => 'editar'],
'/despesas/excluir'     => ['controller' => 'DespesaController', 'metodo' => 'excluir'],
'/tarefas'             => ['controller' => 'TarefaController', 'metodo' => 'index'],
'/tarefas/adicionar'   => ['controller' => 'TarefaController', 'metodo' => 'adicionar'],
'/tarefas/editar'      => ['controller' => 'TarefaController', 'metodo' => 'editar'],
'/tarefas/excluir'     => ['controller' => 'TarefaController', 'metodo' => 'excluir'],
'/plantas'             => ['controller' => 'PlantaController', 'metodo' => 'index'],
'/plantas/adicionar'   => ['controller' => 'PlantaController', 'metodo' => 'adicionar'],
'/plantas/editar'      => ['controller' => 'PlantaController', 'metodo' => 'editar'],
'/plantas/excluir'     => ['controller' => 'PlantaController', 'metodo' => 'excluir'],
'/roupas'             => ['controller' => 'RoupaController', 'metodo' => 'index'],
'/roupas/adicionar'   => ['controller' => 'RoupaController', 'metodo' => 'adicionar'],
'/roupas/editar'      => ['controller' => 'RoupaController', 'metodo' => 'editar'],
'/roupas/excluir'     => ['controller' => 'RoupaController', 'metodo' => 'excluir'],
'/treinos'             => ['controller' => 'TreinoController', 'metodo' => 'index'],
'/treinos/adicionar'   => ['controller' => 'TreinoController', 'metodo' => 'adicionar'],
'/treinos/editar'      => ['controller' => 'TreinoController', 'metodo' => 'editar'],
'/treinos/excluir'     => ['controller' => 'TreinoController', 'metodo' => 'excluir'],
'/viagens'             => ['controller' => 'ViagemController', 'metodo' => 'index'],
'/viagens/adicionar'   => ['controller' => 'ViagemController', 'metodo' => 'adicionar'],
'/viagens/editar'      => ['controller' => 'ViagemController', 'metodo' => 'editar'],
'/viagens/excluir'     => ['controller' => 'ViagemController', 'metodo' => 'excluir'],
];

// Verificação de existência da rota
if (array_key_exists($uri, $rotas)) {
    $controllerName = $rotas[$uri]['controller'];
    $metodo = $rotas[$uri]['metodo'];

    $controller = new $controllerName();
    $controller->$metodo();
} else {
    http_response_code(404);
    require __DIR__ . '/views/404.php';
}
