<?php 
require_once('config.php');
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
}