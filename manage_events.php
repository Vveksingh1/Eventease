<?php
session_start();
require 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}

$today = date('Y-m-d'); // Current date

// Filters & pagination
$filter = $_GET['filter'] ?? 'all';
$search = $_GET['search'] ?? '';
$limit = 10;
$page = $_GET['page'] ?? 1;
$offset = ($page - 1) * $limit;

// Build query
$where = [];
$params = [];
$types = "";

// Filter by date-based status
if ($filter === 'active') {
    $where[] = "date = ?";
    $params[] = $today;
    $types .= "s";
} elseif ($filter === 'upcoming') {
    $where[] = "date > ?";
    $params[] = $today;
    $types .= "s";
} elseif ($filter === 'closed') {
    $where[] = "date < ?";
    $params[] = $today;
    $types .= "s";
}

// Search filter
if (!empty($search)) {
    $where[] = "(name LIKE ? OR venue LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= "ss";
}

$where_sql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Fetch events
$sql = "SELECT * FROM events $where_sql ORDER BY date DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$bind_types = $types . "ii";
$bind_values = array_merge($params, [$limit, $offset]);
if (!empty($bind_values)) {
    $stmt->bind_param($bind_types, ...$bind_values);
}
$stmt->execute();
$result = $stmt->get_result();

// Total rows for pagination
$total_sql = "SELECT COUNT(*) AS total FROM events $where_sql";
$count_stmt = $conn->prepare($total_sql);
if (!empty($params)) {
    $count_stmt->bind_param($types, ...$params);
}
$count_stmt->execute();
$total = $count_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total / $limit);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Events – EventEase</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
<style>
body {font-family:'Poppins',sans-serif;background:#f4f4f4;margin:0;padding:0;}
.container {width:90%;max-width:1200px;margin:50px auto;background:#fff;padding:20px;border-radius:12px;box-shadow:0 4px 10px rgba(0,0,0,0.1);}
h2{text-align:center;margin-bottom:20px;}
.top-controls{display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:20px;}
.search-bar input[type="text"]{padding:8px 12px;border-radius:6px;border:1px solid #ccc;width:200px;}
.search-bar button{padding:8px 12px;border:none;border-radius:6px;background:#23a6d5;color:#fff;cursor:pointer;}
.filter-btns button{padding:8px 14px;border:none;border-radius:6px;cursor:pointer;background:#ddd;color:#333;font-weight:600;}
.filter-btns button.active{background:#23a6d5;color:#fff;}
.export-btn{background:#23d5ab;color:white;padding:8px 12px;border:none;border-radius:6px;font-weight:600;cursor:pointer;}
table{width:100%;border-collapse:collapse;margin-bottom:20px;}
th,td{border:1px solid #ddd;padding:12px;text-align:center;font-size:14px;}
th{background:#23a6d5;color:white;}
table img{width:80px;border-radius:6px;}
.badge{padding:4px 8px;border-radius:6px;color:#fff;font-size:12px;}
.active{background:#23d5ab;}
.closed{background:#d9534f;}
.upcoming{background:#f0ad4e;}
.action-btn{padding:6px 12px;margin:2px;border:none;border-radius:6px;cursor:pointer;font-weight:bold;color:#fff;text-decoration:none;display:inline-block;}
.edit-btn{background:#f0ad4e;}
.edit-btn:hover{background:#ec971f;}
.delete-btn{background:#d9534f;}
.delete-btn:hover{background:#c9302c;}
.pagination{text-align:center;}
.pagination a{padding:6px 10px;margin:2px;background:#ddd;border-radius:6px;text-decoration:none;color:#333;font-weight:600;}
.pagination a.active{background:#23a6d5;color:white;}
</style>
</head>
<body>
<div class="container">
<h2>Manage Events</h2>

<div class="top-controls">
<div class="filter-btns">
<a href="?filter=all"><button class="<?= $filter=='all'?'active':'' ?>">All</button></a>
<a href="?filter=active"><button class="<?= $filter=='active'?'active':'' ?>">Active</button></a>
<a href="?filter=upcoming"><button class="<?= $filter=='upcoming'?'active':'' ?>">Upcoming</button></a>
<a href="?filter=closed"><button class="<?= $filter=='closed'?'active':'' ?>">Closed</button></a>
</div>

<div class="search-bar">
<form method="GET" action="">
<input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
<input type="text" name="search" placeholder="Search by name or venue" value="<?= htmlspecialchars($search) ?>">
<button type="submit">Search</button>
</form>
</div>

<button class="export-btn" onclick="exportTableToCSV()">⬇ Export CSV</button>
</div>

<table id="eventTable">
<tr>
<th>Poster</th><th>Name</th><th>Date</th><th>Venue</th><th>Team Size</th><th>Status</th><th>Participants</th><th>Actions</th>
</tr>
<?php while($row=$result->fetch_assoc()):
if ($row['date'] < $today) {
    $status = 'closed';
} elseif ($row['date'] == $today) {
    $status = 'active';
} else {
    $status = 'upcoming';
}
$status_class = ($status=='active')?'active':(($status=='closed')?'closed':'upcoming');

// Participants count
$eid = $row['id'];
$p_stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM registrations WHERE event_id=?");
$p_stmt->bind_param("i",$eid);
$p_stmt->execute();
$p_res = $p_stmt->get_result()->fetch_assoc();
?>
<tr>
<td>
<?php if(!empty($row['poster'])): ?>
    <img src="uploads/<?= rawurlencode($row['poster']); ?>" alt="Poster">
<?php else: ?>
    No Poster
<?php endif; ?>
</td>
<td><?= htmlspecialchars($row['name']); ?></td>
<td><?= htmlspecialchars($row['date']); ?></td>
<td><?= htmlspecialchars($row['venue']); ?></td>
<td><?= htmlspecialchars($row['team_size']); ?></td>
<td><span class="badge <?= $status_class; ?>"><?= ucfirst($status); ?></span></td>
<td>
    <?= $p_res['cnt'] ?? 0; ?>
    <?php if(($p_res['cnt'] ?? 0) > 0): ?>
        <a class="action-btn" href="view_participants.php?event_id=<?= $row['id']; ?>">View</a>
    <?php endif; ?>
</td>
<td>
<a class="action-btn edit-btn" href="edit_event.php?id=<?= $row['id']; ?>">Edit</a>
<a class="action-btn delete-btn" href="delete_event.php?id=<?= $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>

<div class="pagination">
<?php for($i=1; $i<=$total_pages;$i++): ?>
<a href="?page=<?= $i; ?>&filter=<?= $filter; ?>&search=<?= urlencode($search); ?>" class="<?= $i==$page?'active':'' ?>"><?= $i; ?></a>
<?php endfor; ?>
</div>
</div>

<script>
function exportTableToCSV(){
    var csv = [];
    var rows = document.querySelectorAll("#eventTable tr");
    for(var i=0;i<rows.length;i++){
        var cols = rows[i].querySelectorAll("td, th");
        var row = [];
        for(var j=0;j<cols.length;j++){
            row.push(cols[j].innerText.replace(/,/g,""));
        }
        csv.push(row.join(","));
    }
    var csvFile = new Blob([csv.join("\n")], {type:"text/csv"});
    var downloadLink = document.createElement("a");
    downloadLink.download = "events_export.csv";
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.click();
}
</script>
</body>
</html>

<?php $conn->close(); ?>
