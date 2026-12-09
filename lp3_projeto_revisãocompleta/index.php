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
    '/clientes'                            => ['controller' => 'ClienteController',    'metodo' => 'index'],
    '/clientes/adicionar'                  => ['controller' => 'ClienteController',    'metodo' => 'adicionar'],
    '/clientes/editar'                     => ['controller' => 'ClienteController',    'metodo' => 'editar'],
    '/clientes/excluir'                    => ['controller' => 'ClienteController',    'metodo' => 'excluir'],
    '/generos'                             => ['controller' => 'GeneroController', 'metodo' => 'index'],
    '/generos/adicionar'                   => ['controller' => 'GeneroController', 'metodo' => 'adicionar'],
    '/generos/editar'                      => ['controller' => 'GeneroController', 'metodo' => 'editar'],
    '/generos/excluir'                     => ['controller' => 'GeneroController', 'metodo' => 'excluir'],
    '/livros'                              => ['controller' => 'LivroController', 'metodo' => 'index'],
    '/livros/adicionar'                    => ['controller' => 'LivroController', 'metodo' => 'adicionar'],
    '/livros/editar'                       => ['controller' => 'LivroController', 'metodo' => 'editar'],
    '/livros/excluir'                      => ['controller' => 'LivroController', 'metodo' => 'excluir'],
    '/editoras'                            => ['controller' => 'EditoraController', 'metodo' => 'index'],
    '/editoras/adicionar'                  => ['controller' => 'EditoraController', 'metodo' => 'adicionar'],
    '/editoras/editar'                     => ['controller' => 'EditoraController', 'metodo' => 'editar'],
    '/editoras/excluir'                    => ['controller' => 'EditoraController', 'metodo' => 'excluir'],
    '/autores'                             => ['controller' => 'AutorController', 'metodo' => 'index'],
    '/autores/adicionar'                   => ['controller' => 'AutorController', 'metodo' => 'adicionar'],
    '/autores/editar'                      => ['controller' => 'AutorController', 'metodo' => 'editar'],
    '/autores/excluir'                     => ['controller' => 'AutorController', 'metodo' => 'excluir'],
    '/emprestimos'                         => ['controller' => 'EmprestimoController', 'metodo' => 'index'],
    '/emprestimos/adicionar'               => ['controller' => 'EmprestimoController', 'metodo' => 'adicionar'],
    '/emprestimos/editar'                  => ['controller' => 'EmprestimoController', 'metodo' => 'editar'],
    '/emprestimos/excluir'                 => ['controller' => 'EmprestimoController', 'metodo' => 'excluir'],

    '/musicas'             => ['controller' => 'MusicaController', 'metodo' => 'index'],
    '/musicas/adicionar'   => ['controller' => 'MusicaController', 'metodo' => 'adicionar'],
    '/musicas/editar'      => ['controller' => 'MusicaController', 'metodo' => 'editar'],
    '/musicas/excluir'     => ['controller' => 'MusicaController', 'metodo' => 'excluir'],

    '/alunos'             => ['controller' => 'AlunoController', 'metodo' => 'index'],
    '/alunos/adicionar'   => ['controller' => 'AlunoController', 'metodo' => 'adicionar'],
    '/alunos/editar'      => ['controller' => 'AlunoController', 'metodo' => 'editar'],
    '/alunos/excluir'     => ['controller' => 'AlunoController', 'metodo' => 'excluir'],
       
    '/turmas'             => ['controller' => 'TurmaController', 'metodo' => 'index'],
    '/turmas/adicionar'   => ['controller' => 'TurmaController', 'metodo' => 'adicionar'],
    '/turmas/editar'      => ['controller' => 'TurmaController', 'metodo' => 'editar'],
    '/turmas/excluir'     => ['controller' => 'TurmaController', 'metodo' => 'excluir'],
       
    '/pedidos'             => ['controller' => 'PedidoController', 'metodo' => 'index'],
    '/pedidos/adicionar'   => ['controller' => 'PedidoController', 'metodo' => 'adicionar'],
    '/pedidos/editar'      => ['controller' => 'PedidoController', 'metodo' => 'editar'],
    '/pedidos/excluir'     => ['controller' => 'PedidoController', 'metodo' => 'excluir'],
     
    '/consultas'             => ['controller' => 'ConsultaController', 'metodo' => 'index'],
    '/consultas/adicionar'   => ['controller' => 'ConsultaController', 'metodo' => 'adicionar'],
    '/consultas/editar'      => ['controller' => 'ConsultaController', 'metodo' => 'editar'],
    '/consultas/excluir'     => ['controller' => 'ConsultaController', 'metodo' => 'excluir'],
        
    '/projetos'             => ['controller' => 'ProjetoController', 'metodo' => 'index'],
    '/projetos/adicionar'   => ['controller' => 'ProjetoController', 'metodo' => 'adicionar'],
    '/projetos/editar'      => ['controller' => 'ProjetoController', 'metodo' => 'editar'],
    '/projetos/excluir'     => ['controller' => 'ProjetoController', 'metodo' => 'excluir'],
       
    '/animais'             => ['controller' => 'AnimalController', 'metodo' => 'index'],
    '/animais/adicionar'   => ['controller' => 'AnimalController', 'metodo' => 'adicionar'],
    '/animais/editar'      => ['controller' => 'AnimalController', 'metodo' => 'editar'],
    '/animais/excluir'     => ['controller' => 'AnimalController', 'metodo' => 'excluir'],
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
