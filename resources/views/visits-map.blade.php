<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa de Visitas</title>
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .header {
            background: #2c3e50;
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 1.2em;
            opacity: 0.9;
        }
        
        .map-container {
            height: 500px;
            border-bottom: 5px solid #2c3e50;
        }
        
        #map {
            height: 100%;
            width: 100%;
        }
        
        .visits-info {
            padding: 20px;
            background: #f8f9fa;
        }
        
        .visits-info h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            text-align: center;
        }
        
        .loading {
            text-align: center;
            padding: 50px;
            color: #667eea;
            font-size: 1.2em;
        }
        
        .error {
            text-align: center;
            padding: 30px;
            color: #e74c3c;
            background: #ffeaea;
            margin: 20px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🗺️ Mapa de Visitas</h1>
            <p>Visualización de visitas de clientes</p>
        </div>
        
        <div class="map-container">
            <div id="map"></div>
        </div>
        
        <div class="visits-info">
            <h3>📍 Visitas Registradas</h3>
            <div id="visits-list"></div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <!-- Axios para peticiones AJAX -->
    <script src="https://cdn.jsdelivr.net/npm/axios@1.6.2/dist/axios.min.js"></script>
    
    <script>
        // Función principal
        async function initMap() {
            const mapContainer = document.getElementById('map');
            const visitsList = document.getElementById('visits-list');
            
            // Mostrar loading
            visitsList.innerHTML = '<div class="loading">Cargando visitas...</div>';
            
            try {
                // 1. Inicializar mapa
                const map = L.map('map').setView([19.4326, -99.1332], 5);
                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 18,
                }).addTo(map);
                
                // 2. Obtener token de autenticación
                const loginResponse = await axios.post('/api/login', {
                    email: 'admin@example.com',
                    password: 'password123'
                });
                
                const token = loginResponse.data.data.access_token;
                
                // 3. Obtener visitas
                const visitsResponse = await axios.get('/api/visits', {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });
                
                const visits = visitsResponse.data.data;
                
                // 4. Mostrar visitas en la lista
                if (visits.length === 0) {
                    visitsList.innerHTML = '<div class="loading">No hay visitas registradas</div>';
                } else {
                    visitsList.innerHTML = `
                        <div style="text-align: center; margin-bottom: 15px;">
                            <strong>Total: ${visits.length} visitas</strong>
                        </div>
                    `;
                    
                    visits.forEach(visit => {
                        const visitItem = document.createElement('div');
                        visitItem.style.background = 'white';
                        visitItem.style.padding = '15px';
                        visitItem.style.margin = '10px 0';
                        visitItem.style.borderRadius = '8px';
                        visitItem.style.boxShadow = '0 2px 4px rgba(0,0,0,0.1)';
                        visitItem.style.borderLeft = '4px solid #667eea';
                        
                        visitItem.innerHTML = `
                            <strong>${visit.name}</strong> - ${visit.email}<br>
                            <small style="color: #666;">
                                📍 Lat: ${visit.latitude}, Lng: ${visit.longitude}
                            </small>
                        `;
                        
                        visitsList.appendChild(visitItem);
                    });
                }
                
                // 5. Agregar marcadores al mapa
                const markers = [];
                visits.forEach(visit => {
                    const marker = L.marker([parseFloat(visit.latitude), parseFloat(visit.longitude)])
                        .addTo(map)
                        .bindPopup(`
                            <div style="min-width: 200px;">
                                <h4 style="margin: 0 0 10px 0; color: #2c3e50;">${visit.name}</h4>
                                <p style="margin: 5px 0;"><strong>Email:</strong> ${visit.email}</p>
                                <p style="margin: 5px 0;"><strong>Coordenadas:</strong><br>
                                Lat: ${visit.latitude}<br>
                                Lng: ${visit.longitude}</p>
                            </div>
                        `);
                    
                    markers.push(marker);
                });
                
                // 6. Ajustar zoom para mostrar todos los marcadores
                if (markers.length > 0) {
                    const group = new L.featureGroup(markers);
                    map.fitBounds(group.getBounds().pad(0.1));
                }
                
            } catch (error) {
                console.error('Error:', error);
                visitsList.innerHTML = `
                    <div class="error">
                        <p>❌ Error al cargar las visitas</p>
                        <p>Verifica que la API esté funcionando</p>
                        <button onclick="initMap()" style="margin-top: 10px; padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer;">
                            Reintentar
                        </button>
                    </div>
                `;
            }
        }
        
        // Iniciar el mapa cuando la página cargue
        document.addEventListener('DOMContentLoaded', initMap);
    </script>
</body>
</html>