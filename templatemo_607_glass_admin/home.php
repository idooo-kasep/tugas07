<main class="content-area">
    <header class="top-navbar">
        <h1 class="page-title"><?php echo $pageTitle; ?></h1>
        <div class="nav-actions">
            <div class="search-wrapper glass">
                <input type="text" placeholder="Cari sesuatu...">
            </div>
            <button class="theme-btn glass">🌓</button>
        </div>
    </header>

    <section class="stats-container">
        <div class="stat-card glass">
            <p class="label">Total Revenue</p>
            <h2 class="value">$84,254</h2>
            <p class="trend up">+12.5% dari bulan lalu</p>
        </div>
        <div class="stat-card glass">
            <p class="label">Active Users</p>
            <h2 class="value">24,521</h2>
            <p class="trend up">+8.2% dari bulan lalu</p>
        </div>
        <div class="stat-card glass">
            <p class="label">Total Orders</p>
            <h2 class="value">8,461</h2>
            <p class="trend down">-3.1% dari bulan lalu</p>
        </div>
    </section>

    <section class="data-section glass">
        <h3 class="section-title">Transaksi Terbaru</h3>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>John Doe</td>
                    <td><span class="badge success">Selesai</span></td>
                    <td>$299.00</td>
                </tr>
                <tr>
                    <td>Anna Smith</td>
                    <td><span class="badge warning">Proses</span></td>
                    <td>$1,499.00</td>
                </tr>
            </tbody>
        </table>
    </section>
</main>