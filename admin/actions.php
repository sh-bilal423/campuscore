<?php
require_once '../db.php';
header('Content-Type: application/json');
$action = $_POST['action'] ?? '';

if ($action === 'login') {
    $email=trim($_POST['email']??'');$pass=trim($_POST['password']??'');
    if(!$email||!$pass){echo json_encode(['ok'=>false,'msg'=>'Email and password required.']);exit();}
    $conn=db();$st=$conn->prepare("SELECT id,name,email,password FROM admins WHERE email=?");
    $st->bind_param('s',$email);$st->execute();$row=$st->get_result()->fetch_assoc();$st->close();$conn->close();
    if(!$row){echo json_encode(['ok'=>false,'msg'=>'No admin account with this email.']);exit();}
    if(!password_verify($pass,$row['password'])){echo json_encode(['ok'=>false,'msg'=>'Incorrect password.']);exit();}
    $_SESSION['aid']=$row['id'];$_SESSION['aname']=$row['name'];
    echo json_encode(['ok'=>true,'msg'=>'Welcome '.$row['name'].'!','url'=>BASE_URL.'/admin/dashboard.php']);

} elseif ($action === 'logout') {
    session_destroy();echo json_encode(['ok'=>true,'url'=>BASE_URL.'/admin/login.php']);

} elseif ($action === 'add_teacher') {
    need_admin();
    $name=clean($_POST['name']??'');$email=clean($_POST['email']??'');$pass=trim($_POST['password']??'');
    $dept=clean($_POST['department']??'');$desig=clean($_POST['designation']??'Lecturer');
    if(!$name||!$email||strlen($pass)<6||!$dept){echo json_encode(['ok'=>false,'msg'=>'All fields required. Password min 6 chars.']);exit();}
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){echo json_encode(['ok'=>false,'msg'=>'Valid email required.']);exit();}
    $conn=db();$chk=$conn->prepare("SELECT id FROM teachers WHERE email=?");$chk->bind_param('s',$email);$chk->execute();$chk->store_result();
    if($chk->num_rows>0){echo json_encode(['ok'=>false,'msg'=>'Email already in use.']);$chk->close();$conn->close();exit();}$chk->close();
    $hash=password_hash($pass,PASSWORD_BCRYPT);
    $st=$conn->prepare("INSERT INTO teachers(name,email,password,department,designation)VALUES(?,?,?,?,?)");
    $st->bind_param('sssss',$name,$email,$hash,$dept,$desig);
    echo $st->execute()?json_encode(['ok'=>true,'msg'=>'Teacher added!']):json_encode(['ok'=>false,'msg'=>'Failed.']);
    $st->close();$conn->close();

} elseif ($action === 'add_course') {
    need_admin();
    $code=clean($_POST['code']??'');$title=clean($_POST['title']??'');$credits=intval($_POST['credits']??3);
    $dept=clean($_POST['department']??'');$tid=intval($_POST['teacher_id']??0);
    if(!$code||!$title||!$dept){echo json_encode(['ok'=>false,'msg'=>'Code, title and department required.']);exit();}
    $conn=db();$st=$conn->prepare("INSERT INTO courses(code,title,credits,department,teacher_id)VALUES(?,?,?,?,?)");
    $st->bind_param('ssisi',$code,$title,$credits,$dept,$tid);
    echo $st->execute()?json_encode(['ok'=>true,'msg'=>'Course added!']):json_encode(['ok'=>false,'msg'=>'Failed.']);
    $st->close();$conn->close();

} elseif ($action === 'delete_student') {
    need_admin();$id=intval($_POST['id']??0);$conn=db();
    $st=$conn->prepare("DELETE FROM students WHERE id=?");$st->bind_param('i',$id);
    echo $st->execute()?json_encode(['ok'=>true,'msg'=>'Student deleted.']):json_encode(['ok'=>false,'msg'=>'Failed.']);
    $st->close();$conn->close();

} elseif ($action === 'toggle_student') {
    need_admin();$id=intval($_POST['id']??0);$conn=db();
    $st=$conn->prepare("UPDATE students SET status=IF(status='active','suspended','active') WHERE id=?");$st->bind_param('i',$id);
    echo $st->execute()?json_encode(['ok'=>true,'msg'=>'Status updated.']):json_encode(['ok'=>false,'msg'=>'Failed.']);
    $st->close();$conn->close();

} elseif ($action === 'delete_course') {
    need_admin();$id=intval($_POST['id']??0);$conn=db();
    $st=$conn->prepare("DELETE FROM courses WHERE id=?");$st->bind_param('i',$id);
    echo $st->execute()?json_encode(['ok'=>true,'msg'=>'Course deleted.']):json_encode(['ok'=>false,'msg'=>'Failed.']);
    $st->close();$conn->close();

} elseif ($action === 'update_grade') {
    need_admin();
    $eid=intval($_POST['eid']??0);$grade=clean($_POST['grade']??'N/A');
    $pts=grade_to_points($grade);$conn=db();
    $st=$conn->prepare("UPDATE enrollments SET grade=?,grade_points=? WHERE id=?");$st->bind_param('sdi',$grade,$pts,$eid);
    echo $st->execute()?json_encode(['ok'=>true,'msg'=>'Grade updated.']):json_encode(['ok'=>false,'msg'=>'Failed.']);
    $st->close();$conn->close();

} elseif ($action === 'mark_read') {
    need_admin();$id=intval($_POST['id']??0);$conn=db();
    $conn->query("UPDATE messages SET is_read=1 WHERE id=$id");echo json_encode(['ok'=>true]);$conn->close();

} elseif ($action === 'send_voucher') {
    need_admin();
    $sid=intval($_POST['student_id']??0);$amount=floatval($_POST['amount']??0);
    $due=clean($_POST['due_date']??'');$sem=intval($_POST['semester']??1);$desc=clean($_POST['description']??'Semester Fee');
    if(!$sid||!$amount||!$due){echo json_encode(['ok'=>false,'msg'=>'All fields required.']);exit();}
    $conn=db();$st=$conn->prepare("INSERT INTO fee_vouchers(student_id,amount,due_date,semester,description)VALUES(?,?,?,?,?)");
    $st->bind_param('idssi',$sid,$amount,$due,$desc,$sem); // swap sem and desc
    // Fix: correct bind order
    $st->close();
    $st2=$conn->prepare("INSERT INTO fee_vouchers(student_id,amount,due_date,semester,description)VALUES(?,?,?,?,?)");
    $st2->bind_param('idssi',$sid,$amount,$due,$sem,$desc);
    if($st2->execute()){
        // Also send notification to that student
        $msg="Your fee voucher of Rs.".number_format($amount,2)." for Semester $sem is due on ".date('M d, Y',strtotime($due)).". Please pay before the due date.";
        $title="💳 Fee Voucher Issued — Semester $sem";
        $type='fee';
        $st3=$conn->prepare("INSERT INTO notifications(title,message,type,target_student_id)VALUES(?,?,?,?)");
        $st3->bind_param('sssi',$title,$msg,$type,$sid);$st3->execute();$st3->close();
        echo json_encode(['ok'=>true,'msg'=>'Fee voucher sent and student notified!']);
    } else { echo json_encode(['ok'=>false,'msg'=>'Failed: '.$conn->error]); }
    $st2->close();$conn->close();

} elseif ($action === 'send_notification') {
    need_admin();
    $title=clean($_POST['title']??'');$message=clean($_POST['message']??'');
    $type=clean($_POST['type']??'general');$target=intval($_POST['target']??0);
    if(!$title||!$message){echo json_encode(['ok'=>false,'msg'=>'Title and message required.']);exit();}
    $conn=db();
    if($target>0){
        $st=$conn->prepare("INSERT INTO notifications(title,message,type,target_student_id)VALUES(?,?,?,?)");
        $st->bind_param('sssi',$title,$message,$type,$target);
    } else {
        $st=$conn->prepare("INSERT INTO notifications(title,message,type,target_student_id)VALUES(?,?,?,NULL)");
        $st->bind_param('sss',$title,$message,$type);
    }
    echo $st->execute()?json_encode(['ok'=>true,'msg'=>'Notification sent!']):json_encode(['ok'=>false,'msg'=>'Failed.']);
    $st->close();$conn->close();

} elseif ($action === 'mark_attendance') {
    need_admin();
    $sid=intval($_POST['student_id']??0);$cid=intval($_POST['course_id']??0);
    $date=clean($_POST['date']??date('Y-m-d'));$status=clean($_POST['status']??'present');
    if(!$sid||!$cid){echo json_encode(['ok'=>false,'msg'=>'Student and course required.']);exit();}
    $conn=db();
    // Upsert attendance
    $chk=$conn->query("SELECT id FROM attendance WHERE student_id=$sid AND course_id=$cid AND date='$date'")->fetch_assoc();
    if($chk){
        $conn->query("UPDATE attendance SET status='$status' WHERE id={$chk['id']}");
    } else {
        $st=$conn->prepare("INSERT INTO attendance(student_id,course_id,date,status,marked_by,marked_by_role)VALUES(?,?,?,?,?,?)");
        $aid=$_SESSION['aid'];$role='admin';
        $st->bind_param('iissii',$sid,$cid,$date,$status,$aid,$role);
        // fix: role is string
        $st->close();
        $st2=$conn->prepare("INSERT INTO attendance(student_id,course_id,date,status,marked_by_role)VALUES(?,?,?,?,?)");
        $st2->bind_param('iisss',$sid,$cid,$date,$status,$role);$st2->execute();$st2->close();
    }
    echo json_encode(['ok'=>true,'msg'=>'Attendance marked.']);$conn->close();

} elseif ($action === 'bulk_attendance') {
    need_admin();
    $data=json_decode($_POST['data']??'[]',true);
    $date=clean($_POST['date']??date('Y-m-d'));$cid=intval($_POST['course_id']??0);
    if(empty($data)||!$cid){echo json_encode(['ok'=>false,'msg'=>'No data provided.']);exit();}
    $conn=db();
    foreach($data as $item){
        $sid2=intval($item['student_id']);$st2=clean($item['status']);
        $ex=$conn->query("SELECT id FROM attendance WHERE student_id=$sid2 AND course_id=$cid AND date='$date'")->fetch_assoc();
        if($ex){$conn->query("UPDATE attendance SET status='$st2' WHERE id={$ex['id']}");}
        else{$conn->query("INSERT INTO attendance(student_id,course_id,date,status,marked_by_role)VALUES($sid2,$cid,'$date','$st2','admin')");}
    }
    echo json_encode(['ok'=>true,'msg'=>count($data).' attendance records saved.']);$conn->close();

} else { echo json_encode(['ok'=>false,'msg'=>'Invalid action.']); }
?>
