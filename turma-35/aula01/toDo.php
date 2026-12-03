<?php

if (file_exists('task.json') == true) {
    $arquivo = file_get_contents('task.json');
    $task = json_decode($arquivo, true);
    echo "Arquivo de tarefas foi encontrado!\n";
} else {
    $task = [];
};

$menuOptions = [
    "1" => function () use (&$task) { // Vizualizar tarefas
        showTask($task);
    },
    "2" => function () use (&$task) { //Adicionar Tarefas
        createTask();
    },
    "3" => function () use (&$task) { //"Remover Tarefas
        $task = removeTask($task);
    },
    "4"=> function () use (&$task) { //Alterar tarefas
        alterTask();
    },
    "5" => function () use (&$input) { //Sair do programa
        $input = 5;
    }
];

function createTask()
{
    global $task;
    $aux = trim(readline("Escreva sua tarefa: \n"));
    if (empty($aux)) {
        echo "Não são registrados tarefas vazias!\n";
    } else {
        $task[] = [
            "descricao" => $aux,
            "concluida" => false
        ];
        echo "Tarefa registrada!\n\n";
        saveTask($task);
    }
};

function alterTask()
{
    global $task;
    showTask($task);
    $indexInput = (int) readline("Digite o número da tarefa que deseja alterar: \n");
    $index = $indexInput - 1;
    if (isset($task[$index])) {
        echo "Tarefa" . $task[$index]["concluida"] . " " . $task[$index]["descricao"] . "\n";
        echo "O que você deseja alterar:\n ";
        $alter = (int) readline("1 | Descrição || 2 | Status: ");
        if ($alter == 1) {
            $newValor = readline("Nova descrição: ");
            $task[$index]["descricao"] = $newValor;
        } else {
            $newValor = readline("Digite: 1 | Concluida || 2 Não concluida: ");
            if ($newValor == 1) {
                $concluida = true;
                $task[$index]["concluida"] = $concluida;
            } else {
                $concluida = false;
                $task[$index]["concluida"] = $concluida;
            }
        };
    } else {
        echo "Tarefa não encontrada!\n";
    };
    saveTask($task);
};

function saveTask()
{
    global $task;
    $taskJson = json_encode($task, JSON_PRETTY_PRINT);
    file_put_contents('task.json', $taskJson);
};

function showTask($task)
{
    echo "\033[H\033[J";
    if (empty($task)) {
        echo "Não existem tarefas! Cadastre-as!\n\n";
    } else {
        echo "Lista de tarefas existentes: \n";
        echo "ID  | Status | Tarefa\n";
        foreach ($task as $index => $tasks) {
            $index += 1;            
            echo "$index   | " . ($tasks['concluida'] ? '[X]' : '[ ]') . "    | " . $tasks['descricao'] . "\n";
        };
        echo "\n";
    }
};

function removeTask($task)
{
    $indice = readline("Digite o ID da tarefa que deseja remover: \n");
    $indice -= 1;
    if (isset($task[$indice])) {
        unset($task[$indice]);
        $task = array_values($task);
        saveTask($task);
    } else {
        echo "ID inválido! Tente novamente.\n";
        echo "Pressione Enter continuar: ";
        readline();
    }
    return $task;
}

$input = 0;
while ($input != 5) {
    echo "1 | Visualizar tarefas\n2 | Adicionar Tarefas\n3 | Remover tarefa\n4 | Alterar tarefas\n5 | Sair\n";
    $input = readline("Digite algo: ");
    if (isset($menuOptions[$input])) {
        $menuOptions[$input]();
    } else {
        echo "Opção inválida! Tente novamente.\n";
    };
};