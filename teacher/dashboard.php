<?php
require_once '../db.php';
need_teacher();
$conn=db();$tid=$_SESSION['tid'];
$courses=$conn->query("SELECT c.*,COUNT(e.id) enrolled FROM courses c LEFT JOIN enrollments e ON e.course_id=c.id WHERE c.teacher_id=$tid GROUP BY c.id ORDER BY c.title");
$courses_arr=[];while($r=$courses->fetch_assoc())$courses_arr[]=$r;
$total_students=array_sum(array_column($courses_arr,'enrolled'));
$grades_q=$conn->query("SELECT e.id eid,s.name sn,s.roll_no,c.title ct,c.code,e.grade FROM enrollments e JOIN students s ON e.student_id=s.id JOIN courses c ON e.course_id=c.id WHERE c.teacher_id=$tid ORDER BY c.title,s.name");
$conn->close();
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Teacher Dashboard — CampusCore</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--dark:#051c14;--g:#10b981;--gold:#f59e0b;--b:#2563eb;--r:#ef4444;--sb:252px}
body{font-family:'Poppins',sans-serif;background:#f1f5f9;display:flex;min-height:100vh}
.sidebar{width:var(--sb);background:var(--dark);color:#fff;display:flex;flex-direction:column;position:fixed;height:100vh;overflow-y:auto;z-index:50}
.sbl{padding:22px 18px;border-bottom:1px solid rgba(255,255,255,.07)}.sbl h2{font-size:1.15rem;font-weight:800;color:var(--gold)}.sbl p{font-size:.64rem;color:rgba(255,255,255,.28);margin-top:2px}
.sbu{padding:13px 18px;border-bottom:1px solid rgba(255,255,255,.07);display:flex;align-items:center;gap:9px}
.av{width:36px;height:36px;border-radius:50%;background:var(--g);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.88rem;flex-shrink:0}
.un{font-size:.82rem;font-weight:600}.ur{font-size:.63rem;color:rgba(255,255,255,.33)}
.sbn{flex:1;padding:11px 8px}
.ns{font-size:.57rem;text-transform:uppercase;letter-spacing:.12em;color:rgba(255,255,255,.26);padding:10px 10px 3px}
.ni{display:flex;align-items:center;gap:8px;padding:8px 10px;border-radius:8px;color:rgba(255,255,255,.55);font-size:.8rem;transition:.2s;margin-bottom:1px;cursor:pointer;border:none;background:transparent;width:100%;font-family:'Poppins',sans-serif}
.ni:hover,.ni.on{background:var(--g);color:#fff}.ni i{width:15px;text-align:center}
.sbo{margin:10px;padding:10px;background:rgba(255,255,255,.05);border:none;border-radius:8px;color:rgba(255,255,255,.48);font-family:'Poppins',sans-serif;font-size:.78rem;cursor:pointer;display:flex;align-items:center;gap:7px;width:calc(100% - 20px);transition:.2s}
.sbo:hover{background:rgba(16,185,129,.18);color:#fff}
.main{margin-left:var(--sb);flex:1;padding:24px}
.topbar{margin-bottom:20px}.topbar h1{font-size:1.28rem;font-weight:800;color:#0b1120}.topbar p{font-size:.77rem;color:#64748b;margin-top:2px}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:12px;margin-bottom:20px}
.stat{background:#fff;border-radius:11px;padding:14px;display:flex;align-items:center;gap:11px;box-shadow:0 1px 7px rgba(0,0,0,.06);transition:.3s}
.stat:hover{transform:translateY(-2px)}.sic{width:40px;height:40px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:.95rem;flex-shrink:0}
.s1 .sic{background:#d1fae5;color:var(--g)}.s2 .sic{background:#dbeafe;color:var(--b)}.s3 .sic{background:#fef3c7;color:#d97706}
.sv{font-size:1.25rem;font-weight:800;color:#0b1120}.sl{font-size:.65rem;color:#64748b}
.panel{background:#fff;border-radius:12px;padding:19px;margin-bottom:16px;box-shadow:0 1px 7px rgba(0,0,0,.06);display:none}
.panel.on{display:block}
.ph{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:7px}
.ph h3{font-size:.93rem;font-weight:700;color:#0b1120}
.cg{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:14px}
.cc{border:1.5px solid #e2e8f0;border-radius:11px;padding:16px;transition:.2s;position:relative;overflow:hidden}
.cc::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--g),var(--b))}
.cc:hover{border-color:var(--g);box-shadow:0 4px 14px rgba(16,185,129,.12)}
.cc-code{font-size:.67rem;font-weight:700;color:var(--g);text-transform:uppercase;letter-spacing:.07em}
.cc-title{font-size:.9rem;font-weight:700;color:#0b1120;margin:4px 0 6px}.cc-meta{font-size:.73rem;color:#64748b;margin-bottom:2px}
.big-num{font-size:2.2rem;font-weight:800;color:var(--g);line-height:1;margin-top:10px}.big-lbl{font-size:.7rem;color:#64748b}
.view-btn{margin-top:10px;width:100%;padding:7px;background:#0b1120;color:#fff;border:none;border-radius:7px;font-family:'Poppins',sans-serif;font-size:.78rem;font-weight:600;cursor:pointer;transition:.2s}
.view-btn:hover{background:var(--g)}
table{width:100%;border-collapse:collapse}
th{text-align:left;padding:8px 10px;font-size:.66rem;text-transform:uppercase;letter-spacing:.05em;color:#64748b;background:#f8fafc}
td{padding:9px 10px;font-size:.8rem;border-bottom:1px solid #f1f5f9;vertical-align:middle}
tr:last-child td{border-bottom:none}tr:hover td{background:#f8fafc}
.cpill{padding:2px 7px;border-radius:20px;font-size:.68rem;font-weight:600;background:#dbeafe;color:#1d4ed8}
.gi{padding:4px 7px;border-radius:5px;border:1.5px solid #e2e8f0;font-size:.76rem;width:60px;font-family:'Poppins',sans-serif}
.tb-g{padding:4px 10px;border-radius:5px;border:none;font-size:.7rem;cursor:pointer;background:#d1fae5;color:#065f46;transition:.2s;font-family:'Poppins',sans-serif}
.tb-g:hover{background:var(--g);color:#fff}
.sbr{display:flex;align-items:center;gap:8px;margin-bottom:14px;flex-wrap:wrap}
.si{padding:9px 11px;border:1.5px solid #e2e8f0;border-radius:8px;font-family:'Poppins',sans-serif;font-size:.83rem;color:#0b1120}
.si:focus{outline:none;border-color:var(--g)}
.att-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:9px;max-height:400px;overflow-y:auto}
.att-row{display:flex;align-items:center;justify-content:space-between;background:#f8fafc;border-radius:8px;padding:9px 12px;border:1px solid #e2e8f0}
.att-sname{font-size:.79rem;font-weight:600;color:#0b1120}.att-roll{font-size:.67rem;color:#64748b}
.att-sel{padding:5px 7px;border-radius:6px;border:1.5px solid #e2e8f0;font-size:.73rem;font-family:'Poppins',sans-serif}
.abtn{background:var(--g);color:#fff;border:none;padding:7px 14px;border-radius:7px;font-family:'Poppins',sans-serif;font-size:.76rem;font-weight:600;cursor:pointer;transition:.2s}
.abtn:hover{background:#059669}
.mo{position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:200;display:none;align-items:center;justify-content:center;padding:16px}
.mo.on{display:flex}.mbox{background:#fff;border-radius:16px;padding:26px;width:560px;max-width:100%;max-height:90vh;overflow-y:auto}
.mbox-h{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px}
.mbox h3{font-size:.97rem;font-weight:700;color:#0b1120}.mcls{background:none;border:none;font-size:1.3rem;cursor:pointer;color:#94a3b8}
#toast{position:fixed;bottom:16px;right:16px;background:#0b1120;color:#fff;padding:10px 15px;border-radius:8px;font-size:.8rem;z-index:999;display:none;box-shadow:0 5px 16px rgba(0,0,0,.2)}
#toast.ok{border-left:4px solid var(--g)}#toast.err{border-left:4px solid var(--r)}
.empty{text-align:center;padding:34px;color:#94a3b8;font-size:.85rem}
</style></head><body>
<aside class="sidebar">
  <div class="sbl"><h2>🎓 CampusCore</h2><p>Teacher Portal</p></div>
  <div class="sbu"><div class="av"><?=strtoupper(substr($_SESSION['tname'],0,1))?></div><div><div class="un"><?=htmlspecialchars($_SESSION['tname'])?></div><div class="ur"><?=htmlspecialchars($_SESSION['tdesig'])?></div></div></div>
  <div class="sbn">
    <div class="ns">My Portal</div>
    <button class="ni on" onclick="show('courses')"><i class="fa fa-book-open"></i> My Courses</button>
    <button class="ni" onclick="show('attendance')"><i class="fa fa-calendar-check"></i> Mark Attendance</button>
    <button class="ni" onclick="show('grades')"><i class="fa fa-star-half-stroke"></i> Grade Management</button>
    <button class="ni" onclick="show('students')"><i class="fa fa-users"></i> My Students</button>
  </div>
  <button class="sbo" id="outBtn"><i class="fa fa-sign-out-alt"></i> Logout</button>
</aside>

<main class="main">
  <div class="topbar"><h1>Welcome, <?=htmlspecialchars($_SESSION['tname'])?>! 👋</h1><p><?=date('l, F j, Y')?> &nbsp;·&nbsp; <?=htmlspecialchars($_SESSION['tdept'])?> &nbsp;·&nbsp; <?=htmlspecialchars($_SESSION['tdesig'])?></p></div>
  <div class="stats">
    <div class="stat s1"><div class="sic"><i class="fa fa-book"></i></div><div><div class="sv"><?=count($courses_arr)?></div><div class="sl">My Courses</div></div></div>
    <div class="stat s2"><div class="sic"><i class="fa fa-users"></i></div><div><div class="sv"><?=$total_students?></div><div class="sl">Total Students</div></div></div>
    <div class="stat s3"><div class="sic"><i class="fa fa-chart-bar"></i></div><div><div class="sv"><?=count($courses_arr)>0?round($total_students/count($courses_arr),1):0?></div><div class="sl">Avg/Course</div></div></div>
  </div>

  <!-- MY COURSES -->
  <div class="panel on" id="panel-courses">
    <div class="ph"><h3>📚 My Courses & Enrollment</h3></div>
    <?php if(empty($courses_arr)): ?><div class="empty">No courses assigned yet.</div>
    <?php else: ?><div class="cg">
    <?php foreach($courses_arr as $c): ?>
    <div class="cc">
      <div class="cc-code"><?=$c['code']?></div>
      <div class="cc-title"><?=htmlspecialchars($c['title'])?></div>
      <div class="cc-meta"><i class="fa fa-layer-group"></i> <?=$c['credits']?> credits · <?=$c['department']?></div>
      <div class="big-num"><?=$c['enrolled']?></div><div class="big-lbl">Students Enrolled</div>
      <button class="view-btn" onclick="viewStudents(<?=$c['id']?>,'<?=addslashes($c['title'])?>')"><i class="fa fa-eye"></i> View Students</button>
    </div>
    <?php endforeach; ?></div><?php endif; ?>
  </div>

  <!-- ATTENDANCE -->
  <div class="panel" id="panel-attendance">
    <div class="ph"><h3>📅 Mark Attendance</h3></div>
    <div class="sbr">
      <div><label style="font-size:.75rem;color:#64748b;display:block;margin-bottom:3px">Course</label>
        <select class="si" id="att-c" style="width:210px">
          <option value="">— Select Course —</option>
          <?php foreach($courses_arr as $c): ?><option value="<?=$c['id']?>"><?=$c['code']?> — <?=htmlspecialchars($c['title'])?></option><?php endforeach;?>
        </select>
      </div>
      <div><label style="font-size:.75rem;color:#64748b;display:block;margin-bottom:3px">Date</label><input type="date" class="si" id="att-d" value="<?=date('Y-m-d')?>"></div>
      <div style="margin-top:18px"><button class="abtn" onclick="loadAtt()"><i class="fa fa-users"></i> Load Students</button></div>
      <div style="margin-top:18px"><button class="abtn" id="saveAttBtn" style="display:none;background:#2563eb" onclick="saveAtt()"><i class="fa fa-save"></i> Save Attendance</button></div>
    </div>
    <div id="att-wrap"></div>
  </div>

  <!-- GRADES -->
  <div class="panel" id="panel-grades">
    <div class="ph"><h3>⭐ Grade Management</h3><span style="font-size:.76rem;color:#64748b">Your courses only</span></div>
    <?php if($grades_q->num_rows===0): ?><div class="empty">No students enrolled in your courses yet.</div>
    <?php else: ?>
    <table><thead><tr><th>Student</th><th>Roll No</th><th>Course</th><th>Grade</th><th>Update</th></tr></thead><tbody>
    <?php while($g=$grades_q->fetch_assoc()): ?>
    <tr>
      <td><b><?=htmlspecialchars($g['sn'])?></b></td><td><?=$g['roll_no']?></td>
      <td><span class="cpill"><?=$g['code']?></span> <?=htmlspecialchars($g['ct'])?></td>
      <td id="gd-<?=$g['eid']?>"><?=$g['grade']?></td>
      <td style="display:flex;gap:5px;align-items:center"><input type="text" class="gi" id="gi-<?=$g['eid']?>" value="<?=$g['grade']?>" placeholder="A/B+"><button class="tb-g" onclick="saveGrade(<?=$g['eid']?>)"><i class="fa fa-check"></i> Save</button></td>
    </tr>
    <?php endwhile; ?>
    </tbody></table><?php endif;?>
  </div>

  <!-- MY STUDENTS -->
  <div class="panel" id="panel-students">
    <div class="ph"><h3>👨‍🎓 All My Students</h3></div>
    <div class="sbr">
      <input type="text" class="si" id="srch" placeholder="Search name or roll..." style="flex:1;min-width:140px">
      <select class="si" id="cfltr">
        <option value="">All Courses</option>
        <?php foreach($courses_arr as $c): ?><option value="<?=$c['code']?>"><?=$c['code']?></option><?php endforeach;?>
      </select>
    </div>
    <?php
    $conn3=db();
    $sq=$conn3->query("SELECT s.name,s.roll_no,s.email,s.semester,c.title ct,c.code,e.grade FROM enrollments e JOIN students s ON e.student_id=s.id JOIN courses c ON e.course_id=c.id WHERE c.teacher_id=$tid ORDER BY c.title,s.name");
    $conn3->close();
    ?>
    <table><thead><tr><th>Name</th><th>Roll No</th><th>Course</th><th>Semester</th><th>Grade</th></tr></thead><tbody id="stbody">
    <?php while($s=$sq->fetch_assoc()): ?>
    <tr class="sr" data-code="<?=$s['code']?>" data-q="<?=strtolower($s['name'].$s['roll_no'])?>">
      <td><b><?=htmlspecialchars($s['name'])?></b></td><td><?=$s['roll_no']?></td>
      <td><span class="cpill"><?=$s['code']?></span> <?=htmlspecialchars($s['ct'])?></td>
      <td>Sem <?=$s['semester']?></td><td><?=$s['grade']?></td>
    </tr>
    <?php endwhile;?>
    </tbody></table>
  </div>
</main>

<!-- Modal: View Course Students -->
<div class="mo" id="mo-view"><div class="mbox">
  <div class="mbox-h"><h3 id="mo-title">Students</h3><button class="mcls" onclick="$('#mo-view').removeClass('on')">×</button></div>
  <p id="mo-sub" style="font-size:.77rem;color:#64748b;margin-bottom:14px"></p>
  <div id="mo-body"></div>
</div></div>

<div id="toast"></div>
<script>
function show(p){$('.panel').removeClass('on');$('.ni').removeClass('on');$('#panel-'+p).addClass('on');event.currentTarget.classList.add('on');}
function toast(m,t='ok'){$('#toast').removeClass('ok err').addClass(t).text(m).fadeIn(200);setTimeout(()=>$('#toast').fadeOut(),2500);}
$('#outBtn').on('click',function(){$.post('actions.php',{action:'logout'},function(r){location.href=r.url;},'json');});

function saveGrade(eid){
  const g=$('#gi-'+eid).val().trim();if(!g){toast('Enter a grade.','err');return;}
  $.post('actions.php',{action:'update_grade',eid:eid,grade:g},function(r){if(r.ok){$('#gd-'+eid).text(g);toast('Grade saved!');}else toast(r.msg,'err');},'json');
}

$('#srch,#cfltr').on('input change',function(){
  const q=$('#srch').val().toLowerCase(),f=$('#cfltr').val();
  $('.sr').each(function(){$(this).toggle((!q||$(this).data('q').includes(q))&&(!f||$(this).data('code')===f));});
});

var attStu=<?php
  $conn4=db();
  $all_stu=$conn4->query("SELECT id,name,roll_no FROM students WHERE status='active' ORDER BY name");
  $arr=[];while($r=$all_stu->fetch_assoc())$arr[]=['id'=>$r['id'],'name'=>$r['name'],'roll'=>$r['roll_no']];
  $conn4->close();echo json_encode($arr);
?>;

function loadAtt(){
  const cid=$('#att-c').val();if(!cid){toast('Select a course.','err');return;}
  let html='<div class="att-grid">';
  attStu.forEach(s=>{html+=`<div class="att-row"><div><div class="att-sname">${s.name}</div><div class="att-roll">${s.roll}</div></div><select class="att-sel" data-sid="${s.id}"><option value="present">✅ Present</option><option value="absent">❌ Absent</option><option value="late">⏰ Late</option></select></div>`;});
  html+='</div>';$('#att-wrap').html(html);$('#saveAttBtn').show();
}
function saveAtt(){
  const cid=$('#att-c').val(),date=$('#att-d').val(),data=[];
  $('.att-sel').each(function(){data.push({student_id:$(this).data('sid'),status:$(this).val()});});
  $.post('actions.php',{action:'bulk_attendance',data:JSON.stringify(data),course_id:cid,date:date},function(r){if(r.ok)toast(r.msg);else toast(r.msg,'err');},'json');
}

function viewStudents(cid,cname){
  $('#mo-title').text(cname);
  const code=$('.cc [onclick*="viewStudents('+cid+',"]').closest('.cc').find('.cc-code').text().trim();
  let rows=[],found=0;
  $('tr.sr').each(function(){if($(this).data('code')===code){rows.push($(this));found++;}});
  let html='<table style="width:100%;border-collapse:collapse"><thead><tr><th style="padding:7px 9px;font-size:.67rem;color:#64748b;text-align:left;background:#f8fafc">Name</th><th style="padding:7px 9px;font-size:.67rem;color:#64748b;text-align:left;background:#f8fafc">Roll No</th><th style="padding:7px 9px;font-size:.67rem;color:#64748b;text-align:left;background:#f8fafc">Grade</th></tr></thead><tbody>';
  rows.forEach(r=>{const tds=$(r).find('td');html+=`<tr style="border-bottom:1px solid #f1f5f9"><td style="padding:8px 9px;font-size:.8rem"><b>${tds.eq(0).find('b').text()}</b></td><td style="padding:8px 9px;font-size:.8rem">${tds.eq(1).text()}</td><td style="padding:8px 9px;font-size:.8rem">${tds.eq(4).text()}</td></tr>`;});
  html+='</tbody></table>';
  if(found===0)html='<p style="text-align:center;color:#94a3b8;padding:28px 0">No students enrolled yet.</p>';
  $('#mo-sub').text(found+' student(s) enrolled');$('#mo-body').html(html);$('#mo-view').addClass('on');
}
$('.mo').on('click',function(e){if($(e.target).hasClass('mo'))$(this).removeClass('on');});
</script>
</body></html>
