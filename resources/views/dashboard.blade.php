
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Dashboard</title>
	<!-- Font Awesome (CDN) -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
	<div class="app-shell">
		<aside class="sidebar">
			<h2 class="sidebar-title">Menu</h2>
			<nav>
				<ul class="sidebar-list">
					<li class="sidebar-item"><i class="fa-solid fa-house"></i><span>Home</span></li>
					<li class="sidebar-item"><i class="fa-solid fa-user"></i><span>User</span></li>
					<li class="sidebar-item"><i class="fa-solid fa-envelope"></i><span>Messages</span></li>
					<li class="sidebar-item"><i class="fa-solid fa-bell"></i><span>Notifications</span></li>
					<li class="sidebar-item"><i class="fa-solid fa-gear"></i><span>Settings</span></li>
					<li class="sidebar-item"><i class="fa-solid fa-chart-line"></i><span>Analytics</span></li>
					<li class="sidebar-item"><i class="fa-solid fa-cart-shopping"></i><span>Orders</span></li>
					<li class="sidebar-item"><i class="fa-solid fa-heart"></i><span>Favorites</span></li>
					<li class="sidebar-item"><i class="fa-solid fa-camera"></i><span>Media</span></li>
					<li class="sidebar-item"><i class="fa-solid fa-calendar-days"></i><span>Calendar</span></li>
				</ul>
			</nav>
		</aside>

		<main class="main-content">
			<h1>Dashboard - Font Awesome Icon Examples</h1>
			<p class="note">Sidebar on the left contains the icons and labels. Installation method: CDN (cdnjs).</p>
		</main>
	</div>

	<style>
		.app-shell{display:flex; min-height:80vh}
		.sidebar{width:260px; padding:20px; border-right:1px solid #eee}
		.sidebar-title{margin:0 0 12px 0; font-size:18px}
		.sidebar-list{list-style:none; padding:0; margin:0}
		.sidebar-item{display:flex; align-items:center; gap:12px; padding:10px 8px; border-radius:6px; color:#0f172a}
		.sidebar-item i{font-size:20px; color:#2563eb; width:24px}
		.sidebar-item:hover{background:#f8fafc}
		.main-content{flex:1; padding:24px}
		@media (max-width:700px){.app-shell{flex-direction:column}.sidebar{width:100%; border-right:0; border-bottom:1px solid #eee}}
	</style>

</body>
</html>

	
	


