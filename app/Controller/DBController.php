<?php
class DBController
{
    public function createTable()
    {
        include __DIR__ . "/../model/dbhelper.php";
        $dbCreate = new DBCreate();
        $dbCreate->createTables();
    }

    public function fetchData($function, $param = null)
    {
        include __DIR__ . "/../model/dbfetch.php";
        $dbFetch = new DBFetch();
        if (method_exists($dbFetch, $function)) {
            return $param !== null
            ? call_user_func([$dbFetch, $function], $param)
            : call_user_func([$dbFetch, $function]);
        }
        return ['success' => false, 'error' => 'Invalid function'];
    }

    public function insertData($function, $params)
    {
        include __DIR__ . "/../model/dbinsert.php";
        $dbInsert = new DBInsert();
        if (method_exists($dbInsert, $function)) {
            return call_user_func_array([$dbInsert, $function], $params);
        }
        return ['success' => false, 'error' => 'Invalid function'];
    }

    public function updateData($function, $params)
    {
        include __DIR__ . "/../model/dbupdate.php";
        $dbUpdate = new DBUpdate();
        if (method_exists($dbUpdate, $function)) {
            return call_user_func_array([$dbUpdate, $function], $params);
        }
        return ['success' => false, 'error' => 'Invalid function'];
    }

    public function deleteData($function, $param)
    {
        include __DIR__ . "/../model/dbdelete.php";
        $dbDelete = new DBDelete();
        if (method_exists($dbDelete, $function)) {
            return call_user_func([$dbDelete, $function], $param);
        }
        return ['success' => false, 'error' => 'Invalid function'];
    }
}
