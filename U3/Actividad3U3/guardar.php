<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $action = isset($_POST['action']) ? $_POST['action'] : 'add';

        $dir = __DIR__; 
        $todosFile = $dir . "/todos.txt";
        $completosFile = $dir . "/completos.txt";
        $noCompletadosFile = $dir . "/no_completados.txt";

        if ($action === 'add') {
            $task = isset($_POST['task']) ? trim($_POST['task']) : '';
            $timeout = isset($_POST['timeout']) ? intval($_POST['timeout']) : 0; // minutos

            if ($task === '') {
                header("Location: index.php");
                exit;
            }

            $task = str_replace(array("\r", "\n", "|"), ' ', $task);

            $id = uniqid();
            $created_at = time();
            $line = $id . '|' . $task . '|' . $created_at . '|' . $timeout . "\n";

            $fp = fopen($todosFile, "a");
            if ($fp) {
                fwrite($fp, $line);
                fclose($fp);
            }

            header("Location: index.php");
            exit;
        } elseif ($action === 'complete') {
            $id = isset($_POST['id']) ? $_POST['id'] : '';
            if ($id === '') {
                header("Location: index.php");
                exit;
            }

            $remaining = array();
            if (file_exists($todosFile)) {
                $lines = file($todosFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                foreach ($lines as $line) {
                    $parts = explode('|', $line, 4);
                    if (count($parts) < 3) continue;
                    if ($parts[0] === $id) {
                        $task = $parts[1];
                        $created_at = isset($parts[2]) ? $parts[2] : '';
                        $completed_at = time();
                        $out = $id . '|' . $task . '|' . $created_at . '|' . $completed_at . "\n";
                        $fp = fopen($completosFile, "a");
                        if ($fp) {
                            fwrite($fp, $out);
                            fclose($fp);
                        }
                    } else {
                        $remaining[] = $line;
                    }
                }
                $fp = fopen($todosFile, "w");
                if ($fp) {
                    foreach ($remaining as $r) {
                        fwrite($fp, $r . "\n");
                    }
                    fclose($fp);
                }
            }

            header("Location: index.php");
            exit;
        } else {
            header("Location: index.php");
            exit;
        }
    }
?>