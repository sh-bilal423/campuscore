<?php
require_once 'db.php';
header('Content-Type: application/json');
$action = $_POST['action'] ?? '';

if ($action === 'login') {
    $email = trim($_POST['email'] ?? ''); $pass = trim($_POST['password'] ?? '');
    if (!$email || !$pass) { echo json_encode(['ok'=>false,'msg'=>'Email and password required.']); exit(); }
    $conn = db();
    $st = $conn->prepare("SELECT id,name,email,password,roll_no,department,semester,status FROM students WHERE email=?");
    $st->bind_param('s',$email); $st->execute(); $row = $st->get_result()->fetch_assoc(); $st->close(); $conn->close();
    if (!$row)                                     { echo json_encode(['ok'=>false,'msg'=>'No account found with this email.']); exit(); }
    if ($row['status']==='suspended')              { echo json_encode(['ok'=>false,'msg'=>'Account suspended. Contact admin.']); exit(); }
    if (!password_verify($pass,$row['password']))  { echo json_encode(['ok'=>false,'msg'=>'Incorrect password.']); exit(); }
    $_SESSION['sid']=$row['id'];$_SESSION['sname']=$row['name'];$_SESSION['sroll']=$row['roll_no'];
    $_SESSION['sdept']=$row['department'];$_SESSION['ssem']=$row['semester'];
    echo json_encode(['ok'=>true,'msg'=>'Login successful!','url'=>BASE_URL.'/student_dashboard.php']);

} elseif ($action === 'register') {
    $name=clean($_POST['name']??'');$email=clean($_POST['email']??'');$pass=trim($_POST['password']??'');
    $confirm=trim($_POST['confirm']??'');$roll=clean($_POST['roll_no']??'');$dept=clean($_POST['department']??'');$sem=intval($_POST['semester']??1);
    if(!$name||!$email||!$pass||!$roll||!$dept){echo json_encode(['ok'=>false,'msg'=>'All fields required.']);exit();}
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){echo json_encode(['ok'=>false,'msg'=>'Valid email required.']);exit();}
    if(strlen($pass)<6){echo json_encode(['ok'=>false,'msg'=>'Password min 6 chars.']);exit();}
    if($pass!==$confirm){echo json_encode(['ok'=>false,'msg'=>'Passwords do not match.']);exit();}
    $conn=db();
    $chk=$conn->prepare("SELECT id FROM students WHERE email=? OR roll_no=?");
    $chk->bind_param('ss',$email,$roll);$chk->execute();$chk->store_result();
    if($chk->num_rows>0){echo json_encode(['ok'=>false,'msg'=>'Email or Roll No already registered.']);$chk->close();$conn->close();exit();}
    $chk->close();
    $hash=password_hash($pass,PASSWORD_BCRYPT);
    $st=$conn->prepare("INSERT INTO students(name,email,password,roll_no,department,semester)VALUES(?,?,?,?,?,?)");
    $st->bind_param('sssssi',$name,$email,$hash,$roll,$dept,$sem);
    echo $st->execute()?json_encode(['ok'=>true,'msg'=>'Account created! Please login.']):json_encode(['ok'=>false,'msg'=>'Registration failed.']);
    $st->close();$conn->close();

} elseif ($action === 'logout') {
    session_destroy(); echo json_encode(['ok'=>true,'url'=>BASE_URL.'/index.php']);

} elseif ($action === 'enroll') {
    need_student(); $cid=intval($_POST['course_id']??0); $sid=$_SESSION['sid'];
    $conn=db();
    $chk=$conn->prepare("SELECT id FROM enrollments WHERE student_id=? AND course_id=?");
    $chk->bind_param('ii',$sid,$cid);$chk->execute();$chk->store_result();
    if($chk->num_rows>0){echo json_encode(['ok'=>false,'msg'=>'Already enrolled.']);$chk->close();$conn->close();exit();}
    $chk->close();
    $st=$conn->prepare("INSERT INTO enrollments(student_id,course_id)VALUES(?,?)");
    $st->bind_param('ii',$sid,$cid);
    echo $st->execute()?json_encode(['ok'=>true,'msg'=>'Enrolled successfully!']):json_encode(['ok'=>false,'msg'=>'Failed.']);
    $st->close();$conn->close();

} elseif ($action === 'contact') {
    $name=clean($_POST['name']??'');$email=clean($_POST['email']??'');$subject=clean($_POST['subject']??'');$message=clean($_POST['message']??'');
    if(!$name||!$email||!$subject||strlen($message)<10){echo json_encode(['ok'=>false,'msg'=>'All fields required.']);exit();}
    $conn=db();
    $st=$conn->prepare("INSERT INTO messages(name,email,subject,message)VALUES(?,?,?,?)");
    $st->bind_param('ssss',$name,$email,$subject,$message);
    echo $st->execute()?json_encode(['ok'=>true,'msg'=>'Message sent!']):json_encode(['ok'=>false,'msg'=>'Failed.']);
    $st->close();$conn->close();

} elseif ($action === 'mark_notification') {
    need_student(); $nid=intval($_POST['nid']??0); $sid=$_SESSION['sid'];
    $conn=db();
    $row=$conn->query("SELECT is_read_by FROM notifications WHERE id=$nid")->fetch_assoc();
    if($row){
        $ids=array_filter(explode(',',$row['is_read_by']));
        if(!in_array($sid,$ids)){$ids[]=$sid;$conn->query("UPDATE notifications SET is_read_by='".implode(',',$ids)."' WHERE id=$nid");}
    }
    echo json_encode(['ok'=>true]);$conn->close();

} else { echo json_encode(['ok'=>false,'msg'=>'Invalid action.']); }
?>
