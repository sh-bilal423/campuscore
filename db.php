<?php
// ================================================
// db.php — CampusCore Shared Config
// ================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'campuscore_db');
define('BASE_URL', 'http://localhost/campuscore');

if (session_status() === PHP_SESSION_NONE) session_start();

function db() {
    $c = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($c->connect_error)
        die("<div style='font-family:sans-serif;background:#fee2e2;color:#991b1b;padding:20px;border-radius:8px;margin:20px'><b>Database Error:</b> " . $c->connect_error . "<br><br>Fix: Make sure MySQL is running in XAMPP and you imported database.sql</div>");
    $c->set_charset('utf8');
    return $c;
}

function clean($v) { return htmlspecialchars(strip_tags(trim($v))); }
function go($url)  { header("Location: $url"); exit(); }

function need_student() { if (empty($_SESSION['sid']))  go(BASE_URL.'/index.php'); }
function need_admin()   { if (empty($_SESSION['aid']))  go(BASE_URL.'/admin/login.php'); }
function need_teacher() { if (empty($_SESSION['tid']))  go(BASE_URL.'/teacher/login.php'); }

// GPA calculation from grade letter
function grade_to_points($g) {
    $map = ['A+'=>4.00,'A'=>4.00,'A-'=>3.67,'B+'=>3.33,'B'=>3.00,'B-'=>2.67,
            'C+'=>2.33,'C'=>2.00,'C-'=>1.67,'D+'=>1.33,'D'=>1.00,'F'=>0.00];
    return $map[strtoupper(trim($g))] ?? 0.00;
}

function calc_gpa($student_id, $conn) {
    $st = $conn->prepare("SELECT e.grade, c.credits FROM enrollments e JOIN courses c ON e.course_id=c.id WHERE e.student_id=? AND e.grade != 'N/A'");
    $st->bind_param('i', $student_id);
    $st->execute();
    $res = $st->get_result();
    $total_points = 0; $total_credits = 0;
    while ($r = $res->fetch_assoc()) {
        $pts = grade_to_points($r['grade']);
        $total_points  += $pts * $r['credits'];
        $total_credits += $r['credits'];
    }
    $st->close();
    return $total_credits > 0 ? round($total_points / $total_credits, 2) : 0.00;
}

function gpa_label($gpa) {
    if ($gpa >= 3.7) return ['Distinction', '#10b981'];
    if ($gpa >= 3.0) return ['Good Standing', '#2563eb'];
    if ($gpa >= 2.0) return ['Satisfactory', '#f59e0b'];
    if ($gpa >= 1.0) return ['Probation', '#ef4444'];
    return ['No Grades Yet', '#94a3b8'];
}

function attendance_pct($student_id, $course_id, $conn) {
    $cid_filter = $course_id ? "AND course_id=$course_id" : "";
    $total = $conn->query("SELECT COUNT(*) c FROM attendance WHERE student_id=$student_id $cid_filter")->fetch_assoc()['c'];
    $present = $conn->query("SELECT COUNT(*) c FROM attendance WHERE student_id=$student_id $cid_filter AND status='present'")->fetch_assoc()['c'];
    return $total > 0 ? round($present / $total * 100) : 0;
}
?>
