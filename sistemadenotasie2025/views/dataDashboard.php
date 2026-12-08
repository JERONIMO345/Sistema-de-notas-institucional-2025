 <header class="main-header">
                <div class="header-left">
                    <h1 class="page-title">Panel General</h1>
                    <p class="page-subtitle">Un vistazo rápido a tus métricas clave.</p>
                </div>
                <div class="header-right">
                    <button class="action-button"><i class="fas fa-plus"></i> Añadir Nuevo</button>
                    <div class="search-box">
                        <input type="text" placeholder="Buscar...">
                        <i class="fas fa-search"></i>
                    </div>
                </div>
            </header>

            <section class="metrics-grid">
                <div class="metric-card">
                    <div class="icon-wrap"><i class="fas fa-dollar-sign"></i></div>
                    <div class="metric-info">
                        <p class="metric-value">$85,321</p>
                        <span class="metric-label">Ingresos Totales</span>
                    </div>
                </div>
                <div class="metric-card">
                    <div class="icon-wrap"><i class="fas fa-users"></i></div>
                    <div class="metric-info">
                        <p class="metric-value">1,250</p>
                        <span class="metric-label">Nuevos Usuarios</span>
                    </div>
                </div>
                <div class="metric-card">
                    <div class="icon-wrap"><i class="fas fa-shopping-cart"></i></div>
                    <div class="metric-info">
                        <p class="metric-value">789</p>
                        <span class="metric-label">Pedidos Completados</span>
                    </div>
                </div>
                <div class="metric-card">
                    <div class="icon-wrap"><i class="fas fa-percent"></i></div>
                    <div class="metric-info">
                        <p class="metric-value">18.5%</p>
                        <span class="metric-label">Tasa de Conversión</span>
                    </div>
                </div>
            </section>

            <section class="charts-area">
                <div class="chart-card large-chart">
                    <h2>Rendimiento Mensual</h2>
                    <canvas id="mainChart"></canvas>
                </div>
                <div class="chart-card small-chart">
                    <h2>Fuentes de Tráfico</h2>
                    <canvas id="trafficChart"></canvas>
                </div>
            </section>

            <section class="recent-activity-card">
                <h2>Actividad Reciente</h2>
                <ul>
                    <li><span class="activity-icon"><i class="fas fa-bell"></i></span> Nuevo usuario registrado: **Juan Pérez** <span class="activity-time">hace 5 min</span></li>
                    <li><span class="activity-icon"><i class="fas fa-shopping-bag"></i></span> Pedido #2345 completado por **Ana García** <span class="activity-time">hace 20 min</span></li>
                    <li><span class="activity-icon"><i class="fas fa-chart-line"></i></span> El tráfico web aumentó un 12% <span class="activity-time">hace 1 hora</span></li>
                    <li><span class="activity-icon"><i class="fas fa-tools"></i></span> Actualización del sistema v2.1 aplicada <span class="activity-time">ayer</span></li>
                </ul>
            </section>