<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Dashboard</title>
	<style>
		body { font-family: Arial; padding:40px; background:#f4f6f9; }
		.card { background:white; padding:20px; margin-bottom:20px; border-radius:8px; }
		h1 { margin-bottom:30px; }
	</style>
</head>
<body>
	<h1>Dashboard</h1>

	<div class="card">
		<h3>Total Pemasukkan</h3>
		<h2>Rp {{ number_format($totalMasuk, 0, ',', '.') }}</h2>
	</div>

    <div class="card">
		<h3>Total Pengeluaran</h3>
		<h2>Rp {{ number_format($totalKeluar,0, ',', '.') }}</h2>
	</div>


	 <div class="card">
		<h3>Saldo</h3>
		<h2>Rp {{ number_format($saldo,0, ',', '.') }}</h2>
	</div>

	<br>
	<a href="/login">Login</a>
</body>
</html>