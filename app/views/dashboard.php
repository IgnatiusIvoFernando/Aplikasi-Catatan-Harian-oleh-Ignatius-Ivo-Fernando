<?php
// View: dashboard
require_once __DIR__ . '/../../konektor.php';
session_start();
if(!isset($_SESSION['user_id'])){
    header('Location: /apk_ctt_harian/app/views/login.php');
    exit;
}

$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

// Fetch all info_harian for current user (with kategori name via JOIN)
$user_id = $_SESSION['user_id'];
$sql = "SELECT i.ID, i.JUDUL, i.ISI, k.KATEGORI, i.TANGGAL 
        FROM info_harian i
        LEFT JOIN kategori k ON i.KATEGORI_ID = k.ID
        WHERE i.USER_ID = ? ORDER BY i.TANGGAL DESC";
$stmt = mysqli_prepare($db, $sql);
if($stmt){
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
} else {
    $rows = [];
}

// Fetch counts per kategori for chart (current user only)
$chart_sql = "SELECT k.KATEGORI AS kategori, COUNT(i.ID) AS cnt
              FROM kategori k
              LEFT JOIN info_harian i ON i.KATEGORI_ID = k.ID AND i.USER_ID = ?
              GROUP BY k.ID, k.KATEGORI
              ORDER BY cnt DESC, k.KATEGORI ASC";
$chart_stmt = mysqli_prepare($db, $chart_sql);
$chart_data = [];
if($chart_stmt){
    mysqli_stmt_bind_param($chart_stmt, 'i', $user_id);
    mysqli_stmt_execute($chart_stmt);
    $chart_res = mysqli_stmt_get_result($chart_stmt);
    while($r = mysqli_fetch_assoc($chart_res)){
        $chart_data[] = $r;
    }
    mysqli_stmt_close($chart_stmt);
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>APLIKASI CATATAN HARIAN</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="/apk_ctt_harian/vendor/twbs/bootstrap/dist/css/bootstrap.min.css">
    </head>
    <body>
        <div class="container py-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1>CATATAN HARIAN MAHASISWA</h1>
                <div>
                    <span class="me-2">HALO, <?php echo htmlspecialchars(isset($_SESSION['username']) ? $_SESSION['username'] : 'USER'); ?></span>
                    <a class="btn btn-danger btn-sm" href="/apk_ctt_harian/logout.php">LOGOUT</a>
                </div>
            </div>
            
            <?php if($msg): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="mb-3">
                <a class="btn btn-primary btn-sm" href="/apk_ctt_harian/app/views/tambah_kategori.php" role="button">TAMBAH KATEGORI</a>
                <a class="btn btn-primary btn-sm" href="/apk_ctt_harian/app/views/tambah_ctt.php" role="button">TAMBAH CATATAN</a>
            </div>

            <div class="card mb-4">
                <div class="card-header">STATISTIK KATEGORI</div>
                <div class="card-body">
                    <canvas id="kategoriChart" width="400" height="150" aria-label="Chart kategori"></canvas>
                </div>
            </div>

            <table class="table table-striped">
               <thead>
                   <tr>
                       <th>No.</th>
                       <th>JUDUL</th>
                       <th>ISI</th>
                       <th>KATEGORI</th>
                       <th>TANGGAL</th>
                       <th></th>
                       <th></th>
                   </tr>
               </thead>
               <tbody>
                   <?php if(!empty($rows)): $no = 1; foreach($rows as $row): ?>
                       <tr>
                           <td><?php echo $no++; ?></td>
                           <td><?php echo htmlspecialchars($row['JUDUL']); ?></td>
                           <td><?php echo nl2br(htmlspecialchars($row['ISI'])); ?></td>
                           <td><?php echo htmlspecialchars($row['KATEGORI']); ?></td>
                           <td><?php echo htmlspecialchars($row['TANGGAL']); ?></td>
                           <td><a class="btn btn-info btn-sm" href="/apk_ctt_harian/app/views/modifikasi_ctt.php?id=<?php echo urlencode($row['ID']); ?>">EDIT</a></td>
                           <td><a class="btn btn-danger btn-sm" href="/apk_ctt_harian/app/controllers/script_hapus_ctt.php?id=<?php echo urlencode($row['ID']); ?>">HAPUS</a></td>
                       </tr>
                   <?php endforeach; else: ?>
                       <tr><td colspan="7" class="text-center">TIDAK ADA CATATAN</td></tr>
                   <?php endif; ?>
               </tbody>
            </table>
        </div>
        <script src="/apk_ctt_harian/vendor/twbs/bootstrap/dist/js/bootstrap.min.js"></script>
        <!-- Chart.js from CDN -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            (function(){
                // initial data from server-rendered PHP
                let chartData = <?php echo json_encode($chart_data, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>;

                function toLabels(data){ return data.map(r => (r.kategori || 'LAINNYA').toUpperCase()); }
                function toCounts(data){ return data.map(r => parseInt(r.cnt, 10)); }

                const ctx = document.getElementById('kategoriChart').getContext('2d');
                const kategoriChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: toLabels(chartData),
                        datasets: [{
                            label: 'Jumlah Catatan per Kategori',
                            data: toCounts(chartData),
                            backgroundColor: 'rgba(54, 162, 235, 0.6)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true, ticks: { precision:0 } }
                        }
                    }
                });

                // Fetch updated data and update chart
                async function fetchAndUpdate(){
                    try{
                        const resp = await fetch('/apk_ctt_harian/app/controllers/chart_kategori.php', { credentials: 'same-origin' });
                        if(!resp.ok) throw new Error('Network tidak terhubung dengan baik.');
                        const data = await resp.json();

                        // Update chart labels/datasets
                        kategoriChart.data.labels = toLabels(data);
                        kategoriChart.data.datasets[0].data = toCounts(data);
                        kategoriChart.update();
                    }catch(err){
                        // silently ignore; optionally show console message for debugging
                        console.error('Update chart gagal:', err);
                    }
                }

                // Initial fetch to ensure up-to-date
                fetchAndUpdate();
                // Poll every 10 seconds
                setInterval(fetchAndUpdate, 10000);
            })();
        </script>
    </body>
</html>
