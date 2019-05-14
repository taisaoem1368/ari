<?php 
// include_once 'public/db/config.php';
$_DIR_ = dirname(dirname(__FILE__));
include_once $_DIR_."\db\config.php";

Class mysqli_db {
	public static $conn;

	public function __construct() {
		/*
			mysqli thủ tục
			$mysqli = mysqli_connect( 'localhost', 'username', 'password', 'database');
		*/
		//mysqli hướng đối tượng
		self::$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
		self::$conn->set_charset('utf8');
	}

	public function __destruct() {
		self::$conn->close();
	}

	public function getData($obj) {
		$arr = array();
		while ($row = $obj->fetch_assoc()) {
			$arr[] = $row;
		}
		return $arr;
	}

	public function getDataMotos()
	{
		$data = self::$conn->prepare('SELECT * FROM `motos`');
		$data->execute();
		$result = $data->get_result();
		return $this->getData($result);
	}

	public function deleteMoto($id)
	{
		$sql = self::$conn->prepare('DELETE FROM `motos` WHERE `moto_id` = ?');
		$sql->bind_param('s', $id);
		$sql->execute();
		return true;
	}

	public function updateMoto($moto)
	{
		try {
			$sql = self::$conn->prepare('UPDATE `motos` SET `moto_name`= ?,`moto_color`= ?,`moto_weight`= ?,`moto_size`= ? WHERE `moto_id` = ?');
			$sql->bind_param('ssiis', $moto['moto_name'], $moto['moto_color'], $moto['moto_weight'], $moto['moto_size'], $moto['moto_id']);
			$sql->execute();
			return true;
		} catch(Exception $e)
		{
			error_log($e->getMessage());
			echo "updateMoto Error";
		}
	}
	
	public function insertMoto($moto)
	{

		try {
			$sql = self::$conn->prepare('INSERT INTO `motos`(`moto_id`, `moto_name`, `moto_color`, `moto_weight`, `moto_size`) VALUES (?, ?, ?, ?, ?)');
			$sql->bind_param('sssii', $moto['moto_id'], $moto['moto_name'], $moto['moto_color'], $moto['moto_weight'], $moto['moto_size']);
			$sql->execute();
			return true;
		} catch(Exception $e)
		{
			error_log($e->getMessage());
			echo "insert Error";
		}
	}
}