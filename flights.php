<?php
// Page 7: Flights — search by route, date and seats needed
// Query concept: WHERE + DATE() + comparison filters
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Flights';
require_once __DIR__ . '/includes/header.php';

$from  = trim($_GET['from'] ?? '');
$to    = trim($_GET['to'] ?? '');
$date  = trim($_GET['date'] ?? '');
$seats = max(1, (int)($_GET['seats'] ?? 1));

$sql = "SELECT * FROM flights WHERE seats_available >= ?";
$params = [$seats];
if ($from !== '') { $sql .= " AND from_city = ?"; $params[] = $from; }
if ($to !== '')   { $sql .= " AND to_city = ?";   $params[] = $to; }
if ($date !== '') { $sql .= " AND DATE(departure_time) = ?"; $params[] = $date; }
$sql .= " ORDER BY departure_time ASC, price ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$flights = $stmt->fetchAll();

$cities = $pdo->query(
    "SELECT from_city AS city FROM flights UNION SELECT to_city FROM flights ORDER BY city"
)->fetchAll(PDO::FETCH_COLUMN);
?>
<h1 class="text-4xl font-extrabold mb-2">Flights</h1>
<p class="text-slate-500 mb-8">Search flights by route and date. Add a flight while booking a tour.</p>

<form method="get" class="card bg-white shadow p-5 mb-8 grid gap-4 md:grid-cols-5 items-end">
  <label class="form-control">
    <span class="label-text font-semibold mb-1">From</span>
    <select name="from" class="select select-bordered w-full">
      <option value="">Anywhere</option>
      <?php foreach ($cities as $c): ?><option <?= $from === $c ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?>
    </select>
  </label>
  <label class="form-control">
    <span class="label-text font-semibold mb-1">To</span>
    <select name="to" class="select select-bordered w-full">
      <option value="">Anywhere</option>
      <?php foreach ($cities as $c): ?><option <?= $to === $c ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?>
    </select>
  </label>
  <label class="form-control">
    <span class="label-text font-semibold mb-1">Date</span>
    <input type="date" name="date" value="<?= e($date) ?>" class="input input-bordered w-full">
  </label>
  <label class="form-control">
    <span class="label-text font-semibold mb-1">Passengers</span>
    <input type="number" name="seats" min="1" value="<?= $seats ?>" class="input input-bordered w-full">
  </label>
  <button class="btn btn-primary">Search</button>
</form>

<div class="card bg-white shadow overflow-x-auto">
  <table class="table">
    <thead><tr><th>Airline</th><th>Route</th><th>Departure</th><th>Arrival</th><th>Seats left</th><th class="text-right">Price</th></tr></thead>
    <tbody>
    <?php foreach ($flights as $f): ?>
      <tr class="hover">
        <td><span class="font-bold"><?= e($f['airline']) ?></span><br><span class="text-xs text-slate-400"><?= e($f['flight_no']) ?></span></td>
        <td><?= e($f['from_city']) ?> → <?= e($f['to_city']) ?></td>
        <td><?= e(date('d M Y, h:i A', strtotime($f['departure_time']))) ?></td>
        <td><?= e(date('d M Y, h:i A', strtotime($f['arrival_time']))) ?></td>
        <td><?= (int)$f['seats_available'] ?></td>
        <td class="text-right font-extrabold text-emerald-700"><?= money($f['price']) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$flights): ?><tr><td colspan="6" class="text-center text-slate-500 py-8">No flights match your search.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
