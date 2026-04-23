<?php
require_once '../db.php';
need_admin();
$conn = db();

$ts=$conn->query("SELECT COUNT(*) c FROM students")->fetch_assoc()['c'];
$tt=$conn->query("SELECT COUNT(*) c FROM teachers")->fetch_assoc()['c'];
$tc=$conn->query("SELECT COUNT(*) c FROM courses")->fetch_assoc()['c'];
$te=$conn->query("SELECT COUNT(*) c FROM enrollments")->fetch_assoc()['c'];
$un=$conn->query("SELECT COUNT(*) c FROM messages WHERE is_read=0")->fetch_assoc()['c'];
$tv=$conn->query("SELECT COUNT(*) c FROM fee_vouchers WHERE status='unpaid' OR status='overdue'")->fetch_assoc()['c'];

$students=$conn->query("SELECT * FROM students ORDER BY joined_at DESC");
$teachers_q=$conn->query("SELECT t.*,COUNT(c.id) cnt FROM teachers t LEFT JOIN courses c ON c.teacher_id=t.id GROUP BY t.id ORDER BY t.name");
$courses_q=$conn->query("SELECT c.*,t.name tname FROM courses c LEFT JOIN teachers t ON c.teacher_id=t.id ORDER BY c.department");
$enroll_q=$conn->query("SELECT e.id eid,s.name sn,s.roll_no,c.title ct,c.code,e.grade FROM enrollments e JOIN students s ON e.student_id=s.id JOIN courses c ON e.course_id=c.id ORDER BY c.title,s.name");
$msgs_q=$conn->query("SELECT * FROM messages ORDER BY sent_at DESC LIMIT 60");
$bar_q=$conn->query("SELECT c.code,c.title,COUNT(e.id) cnt FROM courses c LEFT JOIN enrollments e ON e.course_id=c.id GROUP BY c.id ORDER BY cnt DESC");
$fees_q=$conn->query("SELECT fv.*,s.name sn,s.roll_no FROM fee_vouchers fv JOIN students s ON fv.student_id=s.id ORDER BY fv.issued_at DESC");
$notifs_q=$conn->query("SELECT n.*,s.name sn FROM notifications n LEFT JOIN students s ON n.target_student_id=s.id ORDER BY n.created_at DESC LIMIT 30");
$teachers_dd=$conn->query("SELECT id,name FROM teachers ORDER BY name");
$students_dd=$conn->query("SELECT id,name,roll_no FROM students ORDER BY name");

// For attendance panel
$att_courses=$conn->query("SELECT c.id,c.code,c.title,t.name tname FROM courses c LEFT JOIN teachers t ON c.teacher_id=t.id ORDER BY c.title");
$att_students=$conn->query("SELECT id,name,roll_no,department FROM students WHERE status='active' ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Panel — CampusCore</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--dark:#0f0a1e;--r:#dc2626;--gold:#f59e0b;--g:#10b981;--b:#2563eb;--sb:260px}
body{font-family:'Poppins',sans-serif;background:#f1f5f9;display:flex;min-height:100vh}
.sidebar{width:var(--sb);background:var(--dark);color:#fff;display:flex;flex-direction:column;position:fixed;height:100vh;overflow-y:auto;z-index:50}
.sbl{padding:22px 18px;border-bottom:1px solid rgba(255,255,255,.07)}.sbl h2{font-size:1.15rem;font-weight:800;color:var(--gold)}.sbl p{font-size:.64rem;color:rgba(255,255,255,.28);margin-top:2px}
.sbu{padding:13px 18px;border-bottom:1px solid rgba(255,255,255,.07);display:flex;align-items:center;gap:9px}
.av{width:35px;height:35px;border-radius:50%;background:var(--r);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.82rem;flex-shrink:0}
.un2{font-size:.8rem;font-weight:600}.ur{font-size:.63rem;color:rgba(255,255,255,.33)}
.sbn{flex:1;padding:11px 8px}
.ns{font-size:.57rem;text-transform:uppercase;letter-spacing:.12em;color:rgba(255,255,255,.26);padding:10px 10px 3px}
.ni{display:flex;align-items:center;gap:8px;padding:8px 10px;border-radius:8px;color:rgba(255,255,255,.55);font-size:.79rem;transition:.2s;margin-bottom:1px;cursor:pointer;border:none;background:transparent;width:100%;font-family:'Poppins',sans-serif;position:relative}
.ni:hover,.ni.on{background:var(--r);color:#fff}.ni i{width:14px;text-align:center}
.nbdg{position:absolute;right:8px;background:var(--gold);color:#000;border-radius:20px;padding:1px 6px;font-size:.6rem;font-weight:700}
.sbo{margin:10px;padding:10px;background:rgba(255,255,255,.05);border:none;border-radius:8px;color:rgba(255,255,255,.48);font-family:'Poppins',sans-serif;font-size:.78rem;cursor:pointer;display:flex;align-items:center;gap:7px;width:calc(100% - 20px);transition:.2s}
.sbo:hover{background:rgba(220,38,38,.2);color:#fff}
.main{margin-left:var(--sb);flex:1;padding:24px}
.topbar{margin-bottom:20px}.topbar h1{font-size:1.28rem;font-weight:800;color:#0b1120}.topbar p{font-size:.77rem;color:#64748b;margin-top:2px}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(135px,1fr));gap:12px;margin-bottom:20px}
.stat{background:#fff;border-radius:11px;padding:14px;display:flex;align-items:center;gap:11px;box-shadow:0 1px 7px rgba(0,0,0,.06);transition:.3s}
.stat:hover{transform:translateY(-2px)}.sic{width:40px;height:40px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:.95rem;flex-shrink:0}
.s1 .sic{background:#dbeafe;color:var(--b)}.s2 .sic{background:#fef3c7;color:#d97706}.s3 .sic{background:#d1fae5;color:var(--g)}.s4 .sic{background:#ede9fe;color:#7c3aed}.s5 .sic{background:#fee2e2;color:var(--r)}.s6 .sic{background:#fef9c3;color:#ca8a04}
.sv{font-size:1.25rem;font-weight:800;color:#0b1120}.sl{font-size:.65rem;color:#64748b}
.panel{background:#fff;border-radius:12px;padding:19px;margin-bottom:16px;box-shadow:0 1px 7px rgba(0,0,0,.06);display:none}
.panel.on{display:block}
.ph{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:7px}
.ph h3{font-size:.92rem;font-weight:700;color:#0b1120}
.abtn{background:var(--r);color:#fff;border:none;padding:7px 14px;border-radius:7px;font-family:'Poppins',sans-serif;font-size:.76rem;font-weight:600;cursor:pointer;transition:.2s;display:inline-flex;align-items:center;gap:5px}
.abtn:hover{background:#b91c1c}
.abtn-b{background:var(--b)}.abtn-b:hover{background:#1d4ed8}
.abtn-g{background:var(--g)}.abtn-g:hover{background:#059669}
table{width:100%;border-collapse:collapse}
th{text-align:left;padding:8px 10px;font-size:.65rem;text-transform:uppercase;letter-spacing:.05em;color:#64748b;background:#f8fafc}
td{padding:9px 10px;font-size:.8rem;border-bottom:1px solid #f1f5f9;vertical-align:middle}
tr:last-child td{border-bottom:none}tr:hover td{background:#f8fafc}
.pill{padding:2px 8px;border-radius:20px;font-size:.68rem;font-weight:600}
.pa{background:#d1fae5;color:#065f46}.ps{background:#fee2e2;color:#991b1b}
.pread{background:#d1fae5;color:#065f46}.punread{background:#fef3c7;color:#92400e}
.ppaid{background:#d1fae5;color:#065f46}.punpaid{background:#fef3c7;color:#92400e}.poverdue{background:#fee2e2;color:#991b1b}
.pfee{background:#fee2e2;color:#991b1b}.pfestival{background:#fef3c7;color:#92400e}.pgeneral{background:#dbeafe;color:#1d4ed8}.purgent{background:#fee2e2;color:#991b1b}
.tb{padding:4px 10px;border-radius:5px;border:none;font-size:.7rem;cursor:pointer;transition:.2s;font-family:'Poppins',sans-serif}
.tb-r{background:#fee2e2;color:var(--r)}.tb-r:hover{background:var(--r);color:#fff}
.tb-y{background:#fef3c7;color:#92400e}.tb-y:hover{background:var(--gold);color:#000}
.tb-b{background:#dbeafe;color:var(--b)}.tb-b:hover{background:var(--b);color:#fff}
.gi{padding:4px 7px;border-radius:5px;border:1.5px solid #e2e8f0;font-size:.76rem;width:62px;font-family:'Poppins',sans-serif}
/* bar */
.brow{display:flex;align-items:center;gap:9px;margin-bottom:8px}
.blbl{width:170px;font-size:.76rem;color:#334155;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.btrk{flex:1;background:#f1f5f9;border-radius:20px;height:14px;overflow:hidden}
.bfil{height:100%;border-radius:20px;background:var(--b);transition:width .5s}
.bcnt{font-size:.75rem;font-weight:700;color:#0b1120;width:22px;text-align:right}
/* modal */
.mo{position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:200;display:none;align-items:center;justify-content:center;padding:16px}
.mo.on{display:flex}
.mbox{background:#fff;border-radius:16px;padding:26px;width:500px;max-width:100%;max-height:90vh;overflow-y:auto}
.mbox h3{font-size:.97rem;font-weight:700;color:#0b1120;margin-bottom:16px}
.fg{margin-bottom:11px}.fg label{display:block;font-size:.72rem;color:#64748b;margin-bottom:3px;font-weight:500}
.fc{width:100%;padding:9px 11px;border:1.5px solid #e2e8f0;border-radius:7px;font-family:'Poppins',sans-serif;font-size:.83rem;color:#0b1120;transition:.2s}
.fc:focus{outline:none;border-color:var(--r)}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.mbtns{display:flex;gap:8px;margin-top:14px}
.mbts{background:var(--r);color:#fff;border:none;padding:9px 20px;border-radius:7px;font-family:'Poppins',sans-serif;font-weight:700;cursor:pointer;transition:.2s;font-size:.86rem}.mbts:hover{background:#b91c1c}
.mbtc{background:#f1f5f9;color:#334155;border:none;padding:9px 20px;border-radius:7px;font-family:'Poppins',sans-serif;cursor:pointer;font-size:.86rem}.mbtc:hover{background:#e2e8f0}
.amsg{padding:8px 11px;border-radius:7px;font-size:.76rem;margin-bottom:11px;display:none}
.amok{background:#d1fae5;border:1px solid #6ee7b7;color:#065f46}.amerr{background:#fee2e2;border:1px solid #fca5a5;color:#991b1b}
/* attendance grid */
.att-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:10px;max-height:420px;overflow-y:auto;padding-right:4px}
.att-row{display:flex;align-items:center;justify-content:space-between;background:#f8fafc;border-radius:8px;padding:10px 12px;border:1px solid #e2e8f0}
.att-sname{font-size:.8rem;font-weight:600;color:#0b1120}.att-roll{font-size:.68rem;color:#64748b}
.att-sel{padding:5px 8px;border-radius:6px;border:1.5px solid #e2e8f0;font-size:.75rem;font-family:'Poppins',sans-serif;background:#fff}
#toast{position:fixed;bottom:16px;right:16px;background:#0b1120;color:#fff;padding:10px 15px;border-radius:8px;font-size:.8rem;z-index:999;display:none;box-shadow:0 5px 16px rgba(0,0,0,.2)}
#toast.ok{border-left:4px solid var(--g)}#toast.err{border-left:4px solid var(--r)}
</style>
</head>
<body>
<aside class="sidebar">
  <div class="sbl"><h2>🎓 CampusCore</h2><p>Admin Panel</p></div>
  <div class="sbu"><div class="av"><?=strtoupper(substr($_SESSION['aname'],0,1))?></div><div><div class="un2"><?=htmlspecialchars($_SESSION['aname'])?></div><div class="ur">Super Admin</div></div></div>
  <div class="sbn">
    <div class="ns">Overview</div>
    <button class="ni on" onclick="show('overview')"><i class="fa fa-chart-pie"></i> Overview</button>
    <div class="ns">Manage</div>
    <button class="ni" onclick="show('students')"><i class="fa fa-user-graduate"></i> Students</button>
    <button class="ni" onclick="show('teachers')"><i class="fa fa-chalkboard-teacher"></i> Teachers</button>
    <button class="ni" onclick="show('courses')"><i class="fa fa-book"></i> Courses</button>
    <button class="ni" onclick="show('grades')"><i class="fa fa-star"></i> Grades</button>
    <div class="ns">Tools</div>
    <button class="ni" onclick="show('attendance')"><i class="fa fa-calendar-check"></i> Attendance</button>
    <button class="ni" onclick="show('fees')"><i class="fa fa-file-invoice-dollar"></i> Fee Vouchers<?php if($tv>0):?><span class="nbdg"><?=$tv?></span><?php endif;?></button>
    <button class="ni" onclick="show('notifications')"><i class="fa fa-bell"></i> Notifications</button>
    <button class="ni" onclick="show('msgs')"><i class="fa fa-envelope"></i> Messages<?php if($un>0):?><span class="nbdg"><?=$un?></span><?php endif;?></button>
  </div>
  <button class="sbo" id="outBtn"><i class="fa fa-sign-out-alt"></i> Logout</button>
</aside>

<main class="main">
  <div class="topbar"><h1>Admin Dashboard</h1><p><?=date('l, F j, Y')?></p></div>

  <div class="stats">
    <div class="stat s1"><div class="sic"><i class="fa fa-user-graduate"></i></div><div><div class="sv"><?=$ts?></div><div class="sl">Students</div></div></div>
    <div class="stat s2"><div class="sic"><i class="fa fa-chalkboard-teacher"></i></div><div><div class="sv"><?=$tt?></div><div class="sl">Teachers</div></div></div>
    <div class="stat s3"><div class="sic"><i class="fa fa-book-open"></i></div><div><div class="sv"><?=$tc?></div><div class="sl">Courses</div></div></div>
    <div class="stat s4"><div class="sic"><i class="fa fa-layer-group"></i></div><div><div class="sv"><?=$te?></div><div class="sl">Enrollments</div></div></div>
    <div class="stat s5"><div class="sic"><i class="fa fa-file-invoice-dollar"></i></div><div><div class="sv"><?=$tv?></div><div class="sl">Pending Fees</div></div></div>
    <div class="stat s6"><div class="sic"><i class="fa fa-envelope"></i></div><div><div class="sv"><?=$un?></div><div class="sl">Unread Msgs</div></div></div>
  </div>

  <!-- OVERVIEW -->
  <div class="panel on" id="panel-overview">
    <div class="ph"><h3>📊 Enrollments per Course</h3></div>
    <?php $rows=[];while($r=$bar_q->fetch_assoc())$rows[]=$r;$mx=max(array_column($rows,'cnt')?:[1]);
    foreach($rows as $r):$pct=$mx>0?round($r['cnt']/$mx*100):0;?>
    <div class="brow"><div class="blbl" title="<?=$r['title']?>"><?=$r['code']?> — <?=htmlspecialchars($r['title'])?></div><div class="btrk"><div class="bfil" style="width:<?=$pct?>%"></div></div><div class="bcnt"><?=$r['cnt']?></div></div>
    <?php endforeach;?>
  </div>

  <!-- STUDENTS -->
  <div class="panel" id="panel-students">
    <div class="ph"><h3>👨‍🎓 All Students</h3></div>
    <table><thead><tr><th>#</th><th>Name</th><th>Roll No</th><th>Email</th><th>Dept</th><th>Sem</th><th>GPA</th><th>Status</th><th>Actions</th></tr></thead><tbody>
    <?php $i=1;$students->data_seek(0);while($s=$students->fetch_assoc()):
      $conn2=db();$gpa=calc_gpa($s['id'],$conn2);$conn2->close();
    ?>
    <tr id="sr-<?=$s['id']?>">
      <td><?=$i++?></td><td><b><?=htmlspecialchars($s['name'])?></b></td><td><?=$s['roll_no']?></td><td><?=$s['email']?></td><td><?=$s['department']?></td><td><?=$s['semester']?></td>
      <td><b style="color:<?=gpa_label($gpa)[1]?>"><?=$gpa?></b></td>
      <td><span class="pill <?=$s['status']==='active'?'pa':'ps'?>"><?=ucfirst($s['status'])?></span></td>
      <td style="display:flex;gap:4px;flex-wrap:wrap">
        <button class="tb tb-y" onclick="toggleStu(<?=$s['id']?>)"><i class="fa fa-ban"></i></button>
        <button class="tb tb-r" onclick="delStu(<?=$s['id']?>)"><i class="fa fa-trash"></i></button>
      </td>
    </tr>
    <?php endwhile;?>
    </tbody></table>
  </div>

  <!-- TEACHERS -->
  <div class="panel" id="panel-teachers">
    <div class="ph"><h3>👩‍🏫 Teachers</h3><button class="abtn" onclick="openM('addT')"><i class="fa fa-plus"></i> Add Teacher</button></div>
    <table><thead><tr><th>#</th><th>Name</th><th>Email</th><th>Department</th><th>Designation</th><th>Courses</th></tr></thead><tbody>
    <?php $i=1;while($t=$teachers_q->fetch_assoc()):?>
    <tr><td><?=$i++?></td><td><b><?=htmlspecialchars($t['name'])?></b></td><td><?=$t['email']?></td><td><?=$t['department']?></td><td><?=$t['designation']?></td><td><span class="pill pa"><?=$t['cnt']?></span></td></tr>
    <?php endwhile;?>
    </tbody></table>
  </div>

  <!-- COURSES -->
  <div class="panel" id="panel-courses">
    <div class="ph"><h3>📚 Courses</h3><button class="abtn" onclick="openM('addC')"><i class="fa fa-plus"></i> Add Course</button></div>
    <table><thead><tr><th>Code</th><th>Title</th><th>Dept</th><th>Credits</th><th>Teacher</th><th>Del</th></tr></thead><tbody>
    <?php while($c=$courses_q->fetch_assoc()):?>
    <tr id="cr-<?=$c['id']?>"><td><b><?=$c['code']?></b></td><td><?=htmlspecialchars($c['title'])?></td><td><?=$c['department']?></td><td><?=$c['credits']?></td><td><?=htmlspecialchars($c['tname']??'—')?></td><td><button class="tb tb-r" onclick="delCourse(<?=$c['id']?>)"><i class="fa fa-trash"></i></button></td></tr>
    <?php endwhile;?>
    </tbody></table>
  </div>

  <!-- GRADES -->
  <div class="panel" id="panel-grades">
    <div class="ph"><h3>⭐ Grade Management</h3></div>
    <table><thead><tr><th>Student</th><th>Roll No</th><th>Course</th><th>Grade</th><th>GPA Pts</th><th>Update</th></tr></thead><tbody>
    <?php while($e=$enroll_q->fetch_assoc()):$pts=grade_to_points($e['grade']);?>
    <tr><td><b><?=htmlspecialchars($e['sn'])?></b></td><td><?=$e['roll_no']?></td><td><b><?=$e['code']?></b> <?=htmlspecialchars($e['ct'])?></td>
    <td id="gd-<?=$e['eid']?>"><?=$e['grade']?></td><td id="gp-<?=$e['eid']?>"><?=$pts?></td>
    <td style="display:flex;gap:5px;align-items:center"><input type="text" class="gi" id="gi-<?=$e['eid']?>" value="<?=$e['grade']?>" placeholder="A/B+"><button class="tb tb-b" onclick="saveGrade(<?=$e['eid']?>)"><i class="fa fa-check"></i></button></td>
    </tr>
    <?php endwhile;?>
    </tbody></table>
  </div>

  <!-- ATTENDANCE -->
  <div class="panel" id="panel-attendance">
    <div class="ph"><h3>📅 Mark Attendance</h3></div>
    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:16px;align-items:flex-end">
      <div><label style="font-size:.76rem;color:#64748b;display:block;margin-bottom:4px">Select Course</label>
        <select class="fc" id="att-course" style="width:220px">
          <option value="">— Select Course —</option>
          <?php while($ac=$att_courses->fetch_assoc()):?><option value="<?=$ac['id']?>"><?=$ac['code']?> — <?=htmlspecialchars($ac['title'])?></option><?php endwhile;?>
        </select>
      </div>
      <div><label style="font-size:.76rem;color:#64748b;display:block;margin-bottom:4px">Date</label>
        <input type="date" class="fc" id="att-date" value="<?=date('Y-m-d')?>" style="width:160px">
      </div>
      <button class="abtn abtn-b" onclick="loadAttStudents()"><i class="fa fa-users"></i> Load Students</button>
      <button class="abtn abtn-g" id="saveAttBtn" style="display:none" onclick="saveAllAtt()"><i class="fa fa-save"></i> Save All</button>
    </div>
    <div id="att-grid-wrap"></div>
  </div>

  <!-- FEE VOUCHERS -->
  <div class="panel" id="panel-fees">
    <div class="ph"><h3>💳 Fee Vouchers</h3><button class="abtn" onclick="openM('addV')"><i class="fa fa-plus"></i> Issue Voucher</button></div>
    <table><thead><tr><th>Student</th><th>Roll No</th><th>Description</th><th>Sem</th><th>Amount</th><th>Due Date</th><th>Status</th></tr></thead><tbody>
    <?php while($f=$fees_q->fetch_assoc()):?>
    <tr><td><b><?=htmlspecialchars($f['sn'])?></b></td><td><?=$f['roll_no']?></td><td><?=htmlspecialchars($f['description'])?></td><td><?=$f['semester']?></td><td><b>Rs.<?=number_format($f['amount'],2)?></b></td><td><?=date('M d, Y',strtotime($f['due_date']))?></td><td><span class="pill p<?=$f['status']?>"><?=ucfirst($f['status'])?></span></td></tr>
    <?php endwhile;?>
    </tbody></table>
  </div>

  <!-- NOTIFICATIONS -->
  <div class="panel" id="panel-notifications">
    <div class="ph"><h3>🔔 Notifications</h3><button class="abtn" onclick="openM('addN')"><i class="fa fa-plus"></i> Send Notification</button></div>
    <table><thead><tr><th>Title</th><th>Type</th><th>Target</th><th>Sent</th></tr></thead><tbody>
    <?php while($n=$notifs_q->fetch_assoc()):?>
    <tr><td><b><?=htmlspecialchars($n['title'])?></b><br><span style="font-size:.72rem;color:#64748b"><?=substr(htmlspecialchars($n['message']),0,60)?>...</span></td>
    <td><span class="pill p<?=$n['type']?>"><?=ucfirst($n['type'])?></span></td>
    <td><?=$n['target_student_id']?htmlspecialchars($n['sn']):'All Students'?></td>
    <td><?=date('M d, Y',strtotime($n['created_at']))?></td></tr>
    <?php endwhile;?>
    </tbody></table>
  </div>

  <!-- MESSAGES -->
  <div class="panel" id="panel-msgs">
    <div class="ph"><h3>✉️ Contact Messages</h3></div>
    <table><thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Date</th><th>Status</th><th>Action</th></tr></thead><tbody>
    <?php while($m=$msgs_q->fetch_assoc()):?>
    <tr id="mr-<?=$m['id']?>"><td><?=htmlspecialchars($m['name'])?></td><td><?=$m['email']?></td><td><?=htmlspecialchars($m['subject'])?></td><td><?=date('M d, Y',strtotime($m['sent_at']))?></td>
    <td><span class="pill <?=$m['is_read']?'pread':'punread'?>"><?=$m['is_read']?'Read':'Unread'?></span></td>
    <td><?php if(!$m['is_read']):?><button class="tb tb-b" onclick="markRead(<?=$m['id']?>)">Mark Read</button><?php endif;?></td>
    </tr>
    <?php endwhile;?>
    </tbody></table>
  </div>
</main>

<!-- MODAL: Add Teacher -->
<div class="mo" id="mo-addT"><div class="mbox">
  <h3>➕ Add Teacher</h3>
  <div class="amsg amok" id="atOk"></div><div class="amsg amerr" id="atErr"></div>
  <form id="addTF">
    <div class="frow">
      <div class="fg"><label>Full Name</label><input type="text" class="fc" name="name" placeholder="Dr. Name" required></div>
      <div class="fg"><label>Email</label><input type="email" class="fc" name="email" placeholder="teacher@uni.com" required></div>
    </div>
    <div class="frow">
      <div class="fg"><label>Department</label><select class="fc" name="department" required><option value="">— Select —</option><option>Computer Science</option><option>Mathematics</option><option>Physics</option><option>Electrical Engineering</option><option>Business Administration</option></select></div>
      <div class="fg"><label>Designation</label><select class="fc" name="designation"><option>Lecturer</option><option>Assistant Professor</option><option>Associate Professor</option><option>Professor</option></select></div>
    </div>
    <div class="fg"><label>Password (min 6)</label><input type="password" class="fc" name="password" placeholder="Set password" required></div>
    <div class="mbtns"><button type="submit" class="mbts">Save</button><button type="button" class="mbtc" onclick="closeM('addT')">Cancel</button></div>
  </form>
</div></div>

<!-- MODAL: Add Course -->
<div class="mo" id="mo-addC"><div class="mbox">
  <h3>➕ Add Course</h3>
  <div class="amsg amok" id="acOk"></div><div class="amsg amerr" id="acErr"></div>
  <form id="addCF">
    <div class="frow">
      <div class="fg"><label>Code</label><input type="text" class="fc" name="code" placeholder="CS601" required></div>
      <div class="fg"><label>Credits</label><input type="number" class="fc" name="credits" value="3" min="1" max="6"></div>
    </div>
    <div class="fg"><label>Course Title</label><input type="text" class="fc" name="title" placeholder="Full course name" required></div>
    <div class="frow">
      <div class="fg"><label>Department</label><select class="fc" name="department" required><option value="">— Select —</option><option>Computer Science</option><option>Mathematics</option><option>Physics</option><option>Electrical Engineering</option><option>Business Administration</option></select></div>
      <div class="fg"><label>Teacher</label><select class="fc" name="teacher_id"><option value="0">— None —</option><?php while($td=$teachers_dd->fetch_assoc()):?><option value="<?=$td['id']?>"><?=htmlspecialchars($td['name'])?></option><?php endwhile;?></select></div>
    </div>
    <div class="mbtns"><button type="submit" class="mbts">Save</button><button type="button" class="mbtc" onclick="closeM('addC')">Cancel</button></div>
  </form>
</div></div>

<!-- MODAL: Issue Fee Voucher -->
<div class="mo" id="mo-addV"><div class="mbox">
  <h3>💳 Issue Fee Voucher</h3>
  <div class="amsg amok" id="avOk"></div><div class="amsg amerr" id="avErr"></div>
  <form id="addVF">
    <div class="fg"><label>Student</label><select class="fc" name="student_id" required><option value="">— Select Student —</option><?php $students_dd->data_seek(0);while($sd=$students_dd->fetch_assoc()):?><option value="<?=$sd['id']?>"><?=htmlspecialchars($sd['name'])?> (<?=$sd['roll_no']?>)</option><?php endwhile;?></select></div>
    <div class="frow">
      <div class="fg"><label>Amount (Rs.)</label><input type="number" class="fc" name="amount" placeholder="25000" min="1" required></div>
      <div class="fg"><label>Semester</label><select class="fc" name="semester"><?php for($i=1;$i<=8;$i++) echo "<option value='$i'>Semester $i</option>";?></select></div>
    </div>
    <div class="fg"><label>Description</label><input type="text" class="fc" name="description" value="Semester Tuition Fee"></div>
    <div class="fg"><label>Due Date</label><input type="date" class="fc" name="due_date" required></div>
    <div class="mbtns"><button type="submit" class="mbts">Issue & Notify Student</button><button type="button" class="mbtc" onclick="closeM('addV')">Cancel</button></div>
  </form>
</div></div>

<!-- MODAL: Send Notification -->
<div class="mo" id="mo-addN"><div class="mbox">
  <h3>🔔 Send Notification</h3>
  <div class="amsg amok" id="anOk"></div><div class="amsg amerr" id="anErr"></div>
  <form id="addNF">
    <div class="fg"><label>Title</label><input type="text" class="fc" name="title" placeholder="e.g. 🎉 Annual Sports Festival 2024" required></div>
    <div class="frow">
      <div class="fg"><label>Type</label><select class="fc" name="type"><option value="general">General</option><option value="festival">Festival 🎉</option><option value="fee">Fee 💳</option><option value="urgent">Urgent ⚠️</option></select></div>
      <div class="fg"><label>Target</label><select class="fc" name="target"><option value="0">All Students</option><?php $students_dd->data_seek(0);while($sd=$students_dd->fetch_assoc()):?><option value="<?=$sd['id']?>"><?=htmlspecialchars($sd['name'])?></option><?php endwhile;?></select></div>
    </div>
    <div class="fg"><label>Message</label><textarea class="fc" name="message" rows="4" placeholder="Write your notification message..." required></textarea></div>
    <div class="mbtns"><button type="submit" class="mbts">Send Notification</button><button type="button" class="mbtc" onclick="closeM('addN')">Cancel</button></div>
  </form>
</div></div>

<div id="toast"></div>

<script>
function show(p){$('.panel').removeClass('on');$('.ni').removeClass('on');$('#panel-'+p).addClass('on');event.currentTarget.classList.add('on');}
function openM(n){$('#mo-'+n).addClass('on');}function closeM(n){$('#mo-'+n).removeClass('on');}
$('.mo').on('click',function(e){if($(e.target).hasClass('mo'))$(this).removeClass('on');});
function toast(m,t='ok'){$('#toast').removeClass('ok err').addClass(t).text(m).fadeIn(200);setTimeout(()=>$('#toast').fadeOut(),2500);}

$('#outBtn').on('click',function(){$.post('actions.php',{action:'logout'},function(r){location.href=r.url;},'json');});

function toggleStu(id){if(!confirm('Toggle status?'))return;$.post('actions.php',{action:'toggle_student',id:id},function(r){r.ok?location.reload():toast(r.msg,'err');},'json');}
function delStu(id){if(!confirm('Delete student permanently?'))return;$.post('actions.php',{action:'delete_student',id:id},function(r){if(r.ok){$('#sr-'+id).fadeOut(300,function(){$(this).remove();});toast('Deleted.');}else toast(r.msg,'err');},'json');}
function delCourse(id){if(!confirm('Delete course?'))return;$.post('actions.php',{action:'delete_course',id:id},function(r){if(r.ok){$('#cr-'+id).fadeOut(300,function(){$(this).remove();});toast('Deleted.');}else toast(r.msg,'err');},'json');}
function saveGrade(eid){const g=$('#gi-'+eid).val().trim();if(!g){toast('Enter grade.','err');return;}$.post('actions.php',{action:'update_grade',eid:eid,grade:g},function(r){if(r.ok){$('#gd-'+eid).text(g);toast('Grade saved!');}else toast(r.msg,'err');},'json');}
function markRead(id){$.post('actions.php',{action:'mark_read',id:id},function(r){if(r.ok){$('#mr-'+id+' .pill').removeClass('punread').addClass('pread').text('Read');$('#mr-'+id+' .tb-b').remove();toast('Marked read.');}});}

// Forms
function bindForm(formId,action,okId,errId,modalId){
  $('#'+formId).on('submit',function(e){e.preventDefault();$('#'+okId+',#'+errId).hide();
    $.post('actions.php',$(this).serialize()+'&action='+action,function(r){
      if(r.ok){$('#'+okId).html('✓ '+r.msg).show();setTimeout(()=>{closeM(modalId);location.reload();},1200);}
      else $('#'+errId).html(r.msg).show();
    },'json');
  });
}
bindForm('addTF','add_teacher','atOk','atErr','addT');
bindForm('addCF','add_course','acOk','acErr','addC');
bindForm('addVF','send_voucher','avOk','avErr','addV');
bindForm('addNF','send_notification','anOk','anErr','addN');

// Attendance
var attStudents=<?php
  $att_students->data_seek(0);
  $arr=[];while($s=$att_students->fetch_assoc())$arr[]=['id'=>$s['id'],'name'=>$s['name'],'roll'=>$s['roll_no']];
  echo json_encode($arr);
?>;

function loadAttStudents(){
  const cid=$('#att-course').val();
  if(!cid){toast('Select a course first.','err');return;}
  // Show all students with attendance selectors
  let html='<div class="att-grid">';
  attStudents.forEach(s=>{
    html+=`<div class="att-row" id="ar-${s.id}">
      <div><div class="att-sname">${s.name}</div><div class="att-roll">${s.roll}</div></div>
      <select class="att-sel" data-sid="${s.id}">
        <option value="present">✅ Present</option>
        <option value="absent">❌ Absent</option>
        <option value="late">⏰ Late</option>
      </select>
    </div>`;
  });
  html+='</div>';
  $('#att-grid-wrap').html(html);
  $('#saveAttBtn').show();
}

function saveAllAtt(){
  const cid=$('#att-course').val(),date=$('#att-date').val();
  const data=[];
  $('.att-sel').each(function(){data.push({student_id:$(this).data('sid'),status:$(this).val()});});
  $.post('actions.php',{action:'bulk_attendance',data:JSON.stringify(data),course_id:cid,date:date},function(r){
    if(r.ok)toast(r.msg);else toast(r.msg,'err');
  },'json');
}
</script>
</body></html>
