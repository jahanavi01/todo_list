<?php
    $tasks=[];
    $nextId=1;

    function addTask(&$tasks, &$nextId) {
        echo "enter name : ";
        $name = trim(fgets(STDIN));
        if(strlen($name)==0){
            echo "Name cannot be empty!" . "\n";
            return;
        }
        $tasks[$nextId] = ["name"=> $name,"status"=> "Pending"];
        $nextId++;
        echo "Task added"."\n";
     echo "------------------------------"."\n";
    }
    ;
    function showTasks($tasks) {
        if(empty($tasks)){
            echo "No tasks"."\n";
            return;
        }
        foreach($tasks as $id =>$task){
            echo "ID:{$id} | Name: {$task['name']} | Status: {$task['status']}" . "\n";
        }
     echo "------------------------------"."\n";
    }
   
    function upadateTask(&$tasks) {
        echo "Enter task ID: ";
        $id = (int )trim(fgets(STDIN));
        if(!array_key_exists($id,$tasks)){
            echo "ID not found!"."\n";
            return;
        }
        echo "Enter new name: ";
        $name = trim(fgets(STDIN));
        if(!empty($name)){
            $tasks[$id]["name"] = $name;
        }
    echo "Enter new status (Done/Pending, or press Enter to skip): ";
    $newStatus = trim(fgets(STDIN));
    if (!empty($newStatus)) {
        $newStatus = strtolower($newStatus);
        if ($newStatus === 'done' || $newStatus === 'pending') {
            $tasks[$id]['status'] = ucfirst($newStatus);
        } else {
            echo "Invalid status provided. Status not updated.\n";
        }       
    }
    echo "------------------------------"."\n";
}

    function deleteTask(&$tasks) {
    echo "Enter task ID to delete: ";
    $id = (int)trim(fgets(STDIN));

    if (!array_key_exists($id, $tasks)) {
        echo "Error: Task with ID {$id} not found!\n";
        return;
    }
    unset($tasks[$id]);
    echo "Task {$id} deleted successfully.\n";
    echo "------------------------------"."\n";
    }

    while(true){
        echo " Menu: 1 Add, 2 Show, 3 Upadate, 4 Delete, 0 Exit" . "\n";
        echo "-------------------------------"."\n";
        echo "Enter your choice: ";
        $choice=trim(fgets(STDIN));
        switch($choice){
            case 0:
                echo "Goodbye!" . "\n";
                exit;
            case 1:
                addTask($tasks,$nextId);
                break;
            case 2:
                showTasks($tasks);
                break;
            case 3:
                upadateTask($tasks);
                break;
            case 4: 
                deleteTask($tasks);
                break;
            default:
                echo "Invalid choice, please try again." . "\n";
                break;
        }

    }
 ?>