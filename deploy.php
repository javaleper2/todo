<?php
namespace Deployer;

require 'recipe/laravel.php';

// Config

set('repository', 'https://github.com/javaleper2/todo.git');

add('shared_files', []);
add('shared_dirs', []);
add('writable_dirs', []);

// Hosts

host('192.168.1.188')
    ->set('remote_user', 'sa04-deployer')
    ->set('identity_file', '~/.ssh/hermes_lemp_ed25519')
    ->set('ssh_arguments', ['-o HostKeyAlias=172.16.211.118'])
    ->set('deploy_path', '/var/www/es-cipfpbatoi-deployer/html');

// Hooks

after('deploy:failed', 'deploy:unlock');
