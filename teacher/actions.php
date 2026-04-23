<?php
require_once '../db.php';
header('Content-Type: application/json');
$action = $_POST['action'] ?? '';

if ($action === 'login') {
    $email=trim($_POST['email']??'');$pass=trim($_POST['password']??'');
    if(!$email||!$pass){echo json_encode(['ok'=>false,'msg'=>'Email and password required.']);exit();}
    $conn=db();$st=$conn->prepare("SELECT id,name,email,password,department,designation FROM teachers WHERE email=?");
    $st->bind_param('s',$email);$st->execute();$row=$st->get_result()->fetch_assoc();$st->close();$conn->close();
    if(!$row){echo json_encode(['ok'=>false,'msg'=>'No teacher account with this email.']);exit();}
    if(!password_verify($pass,$row['password'])){echo json_encode(['ok'=>false,'msg'=>'Incorrect password.']);exit();}
    $_SESSION['tid']=$row['id'];$_SESSION['tname']=$row['name'];$_SESSION['tdept']=$row['department'];$_SESSION['tdesig']=$row['designation'];
    echo json_encode(['ok'=>true,'msg'=>'Welcome '.$row['name'].'!','url'=>BASE_URL.'/teacher/dashboard.php']);

} elseif ($action === 'logout') {
    session_destroy();echo json_encode(['ok'=>true,'url'=>BASE_URL.'/teacher/login.php']);

} elseif ($action === 'update_grade') {
    need_teacher();
    $eid=intval($_POST['eid']??0);$grade=clean($_POST['grade']??'N/A');$tid=$_SESSION['tid'];
    $pts=grade_to_points($grade);$conn=db();
    $chk=$conn->prepare("SELECT e.id FROM enrollments e JOIN courses c ON e.course_id=c.id WHERE e.id=? AND c.teacher_id=?");
    $chk->bind_param('ii',$eid,$tid);$chk->execute();$chk->store_result();
    if($chk->num_rows===0){echo json_encode(['ok'=>false,'msg'=>'Not authorized.']);$chk->close();$conn->close();exit();}$chk->close();
    $st=$conn->prepare("UPDATE enrollments SET grade=?,grade_points=? WHERE id=?");$st->bind_param('sdi',$grade,$pts,$eid);
    echo $st->execute()?json_encode(['ok'=>true,'msg'=>'Grade saved.']):json_encode(['ok'=>false,'msg'=>'Failed.']);
    $st->close();$conn->close();

} elseif ($action === 'bulk_attendance') {
    need_teacher();
    $data=json_decode($_POST['data']??'[]',true);$date=clean($_POST['date']??date('Y-m-d'));$cid=intval($_POST['course_id']??0);$tid=$_SESSION['tid'];
    if(empty($data)||!$cid){echo json_encode(['ok'=>false,'msg'=>'No data.']);exit();}
    // Verify teacher owns this course
    $conn=db();
    $chk=$conn->query("SELECT id FROM courses WHERE id=$cid AND teacher_id=$tid")->fetch_assoc();
    if(!$chk){echo json_encode(['ok'=>false,'msg'=>'Not your course.']);$conn->close();exit();}
    foreach($data as $item){
        $sid=intval($item['student_id']);$st2=clean($item['status']);
        $ex=$conn->query("SELECT id FROM attendance WHERE student_id=$sid AND course_id=$cid AND date='$date'")->fetch_assoc();
        if($ex){$conn->query("UPDATE attendance SET status='$st2' WHERE id={$ex['id']}");}
        else{$conn->query("INSERT INTO attendance(student_id,course_id,date,status,marked_by_role)VALUES($sid,$cid,'$date','$st2','teacher')");}
    }
    echo json_encode(['ok'=>true,'msg'=>count($data).' records saved.']);$conn->close();

} else { echo json_encode(['ok'=>false,'msg'=>'Invalid action.']); }
?>
