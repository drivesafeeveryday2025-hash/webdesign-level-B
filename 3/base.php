<?php
date_default_timezone_set("Asia/Taipei");
session_start();

class DB
{
    protected $dsn = "mysql:host=localhost;charset=utf8mb4;dbname=db03";
    protected $table;
    protected $pdo;

    public function __construct($table)
    {
        $this->table = $table;
        $this->pdo = new PDO($this->dsn, 'root', '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    private function arrayToSql($array)
    {
        $tmp = [];
        foreach ($array as $key => $val) {
            $tmp[] = "`$key`='$val'";
        }
        return $tmp;
    }

    public function all(...$arg)
    {
        $sql = "SELECT * FROM `{$this->table}` ";
        if (!empty($arg[0])) {
            if (is_array($arg[0])) {
                $sql .= " WHERE " . join(" && ", $this->arrayToSql($arg[0]));
            } else {
                $sql .= $arg[0];
            }
        }
        if (!empty($arg[1])) {
            $sql .= " " . $arg[1];
        }
        return $this->pdo->query($sql)->fetchAll();
    }

    public function count(...$arg)
    {
        $sql = "SELECT COUNT(*) FROM `{$this->table}` ";
        if (!empty($arg[0])) {
            if (is_array($arg[0])) {
                $sql .= " WHERE " . join(" && ", $this->arrayToSql($arg[0]));
            } else {
                $sql .= $arg[0];
            }
        }
        if (!empty($arg[1])) {
            $sql .= " " . $arg[1];
        }
        return (int)$this->pdo->query($sql)->fetchColumn();
    }

    public function sum($col, ...$arg)
    {
        $sql = "SELECT SUM(`$col`) FROM `{$this->table}` ";
        if (!empty($arg[0])) {
            if (is_array($arg[0])) {
                $sql .= " WHERE " . join(" && ", $this->arrayToSql($arg[0]));
            } else {
                $sql .= $arg[0];
            }
        }
        return (int)$this->pdo->query($sql)->fetchColumn();
    }

    public function max($col)
    {
        return (int)$this->pdo->query("SELECT MAX(`$col`) FROM `{$this->table}`")->fetchColumn();
    }

    public function find($id)
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE ";
        if (is_array($id)) {
            $sql .= join(" && ", $this->arrayToSql($id));
        } else {
            $sql .= "`id`='$id'";
        }
        return $this->pdo->query($sql)->fetch();
    }

    public function save($array)
    {
        if (isset($array['id'])) {
            $id = $array['id'];
            unset($array['id']);
            $sql = "UPDATE `{$this->table}` SET " . join(", ", $this->arrayToSql($array)) . " WHERE `id`='$id'";
            return $this->pdo->exec($sql);
        } else {
            $cols = array_keys($array);
            $vals = array_values($array);
            $sql = "INSERT INTO `{$this->table}` (`" . join("`,`", $cols) . "`) VALUES ('" . join("','", $vals) . "')";
            return $this->pdo->exec($sql);
        }
    }

    public function del($id)
    {
        $sql = "DELETE FROM `{$this->table}` WHERE ";
        if (is_array($id)) {
            $sql .= join(" && ", $this->arrayToSql($id));
        } else {
            $sql .= "`id`='$id'";
        }
        return $this->pdo->exec($sql);
    }
}

function to($url)
{
    header("location:" . $url);
    exit;
}

function q($sql)
{
    $pdo = new PDO("mysql:host=localhost;charset=utf8mb4;dbname=db03", 'root', '');
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

$Poster = new DB('poster');
$Movie = new DB('movie');
$Orders = new DB('orders');

$levelNames = [
    1 => '普遍級',
    2 => '保護級',
    3 => '輔導級',
    4 => '限制級',
];

$sessionTimes = [
    1 => '14:00~16:00',
    2 => '16:00~18:00',
    3 => '18:00~20:00',
    4 => '20:00~22:00',
    5 => '22:00~24:00',
];
?>
