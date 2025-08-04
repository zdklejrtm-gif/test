<? require_once($_SERVER["DOCUMENT_ROOT"]."/include_utf8.php"); ?>
<?

$uid= $_POST['uid'];
$upw= $_POST['upw'];
$rtnok= $_POST['rtnok'];




If(empty($rtnok)){ 
$rtnok = "/admin/cs/list";
}



If($uid == "admin11" && $upw == "master12!@"){
	set_session($cf_login_session_name, "true");
	goto_url($rtnok);
}Else{
	alertAndRedirect('관리자 권한이 없습니다. 담당자에게 문의하세요','/admin/common/loginFrm');
} 

?>