<?php
require_once ("connect.php");
if (!isset($_SESSION['id']))
	exit();



$category_id = $_POST['category_id'];
$comp_id = $_POST['comp_id'];
$user_id = $_SESSION['id'];
$add_new_vote = $_POST['add_new_vote'];

$stmt = $mysql->prepare('DELETE FROM votes WHERE user_id = ? AND category_id = ?');
$stmt->bind_param('ii', $user_id, $category_id);
$stmt->execute();

if ($add_new_vote) {
	$stmt = $mysql->prepare('INSERT INTO votes (user_id, category_id, comp_id) VALUES(?, ?, ?)');
	$stmt->bind_param('iii', $user_id, $category_id, $comp_id);
	try {
		$stmt->execute();
	} catch (Exception $e) {

		$result = array(
			'success' => 0,
			'error' => 'Error: can\'t upload a vote'
		);
		echo json_encode($result);
	}
}


$result = array(
	'success' => 1,
	'msg' => $add_new_vote,
	'error' => null,
);


echo json_encode($result);

?>