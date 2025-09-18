<template>
    <div class="visit-map-container">
        <div class="header">
            <h1>Mapa de Visitas</h1>
            <p>Visualización de visitas de clientes en el mapa</p>
        </div>
        
        <div class="map-container">
            <div id="map" ref="mapContainer"></div>
        </div>

        <div class="visits-list" v-if="visits.length > 0">
            <h3>Lista de Visitas ({{ visits.length }})</h3>
            <div class="visit-item" v-for="visit in visits" :key="visit.id">
                <div class="visit-info">
                    <strong>{{ visit.name }}</strong> - {{ visit.email }}
                </div>
                <div class="visit-coords">
                    Lat: {{ visit.latitude }}, Lng: {{ visit.longitude }}
                </div>
            </div>
        </div>

        <div v-if="loading" class="loading">
            <p>Cargando visitas...</p>
        </div>

        <div v-if="error" class="error">
            <p>Error: {{ error }}</p>
            <button @click="fetchVisits" class="retry-btn">Reintentar</button>
        </div>
    </div>
</template>

<script>
import 'leaflet/dist/leaflet.css';
import L from 'leaflet';
import axios from 'axios';

// Fix para iconos de Leaflet
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon-2x.png',
    iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
});

export default {
    name: 'VisitMap',
    data() {
        return {
            map: null,
            visits: [],
            loading: false,
            error: null,
            markers: []
        };
    },
    mounted() {
        this.initMap();
        this.fetchVisits();
    },
    methods: {
        initMap() {
            this.map = L.map(this.$refs.mapContainer).setView([19.4326, -99.1332], 5);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 18,
            }).addTo(this.map);
        },

        async fetchVisits() {
            this.loading = true;
            this.error = null;

            try {
                // Primero intentamos hacer login para obtener token
                const loginResponse = await axios.post('/api/login', {
                    email: 'admin@example.com',
                    password: 'password123'
                });

                const token = loginResponse.data.data.access_token;

                // Luego obtenemos las visitas con el token
                const response = await axios.get('/api/visits', {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });

                this.visits = response.data.data;
                this.addMarkersToMap();
                
            } catch (error) {
                console.error('Error:', error);
                this.error = 'Error al cargar las visitas. Verifica que el servidor esté funcionando.';
            } finally {
                this.loading = false;
            }
        },

        addMarkersToMap() {
            // Limpiar marcadores anteriores
            this.markers.forEach(marker => this.map.removeLayer(marker));
            this.markers = [];

            // Agregar nuevos marcadores
            this.visits.forEach(visit => {
                const marker = L.marker([parseFloat(visit.latitude), parseFloat(visit.longitude)])
                    .addTo(this.map)
                    .bindPopup(`
                        <div class="popup-content">
                            <h4>${visit.name}</h4>
                            <p><strong>Email:</strong> ${visit.email}</p>
                            <p><strong>Coordenadas:</strong><br>
                            Lat: ${visit.latitude}<br>
                            Lng: ${visit.longitude}</p>
                        </div>
                    `);

                this.markers.push(marker);
            });

            // Ajustar zoom para mostrar todos los marcadores
            if (this.markers.length > 0) {
                const group = new L.featureGroup(this.markers);
                this.map.fitBounds(group.getBounds().pad(0.1));
            }
        }
    }
};
</script>

<style scoped>
.visit-map-container {
    padding: 20px;
    max-width: 1200px;
    margin: 0 auto;
    font-family: 'Arial', sans-serif;
}

.header {
    text-align: center;
    margin-bottom: 30px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 30px;
    border-radius: 15px;
    color: white;
}

.header h1 {
    margin: 0;
    font-size: 2.5em;
    font-weight: 300;
}

.header p {
    margin: 10px 0 0 0;
    font-size: 1.2em;
    opacity: 0.9;
}

.map-container {
    height: 500px;
    margin-bottom: 30px;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    border: 3px solid #e9ecef;
}

#map {
    height: 100%;
    width: 100%;
}

.visits-list {
    background: #f8f9fa;
    padding: 25px;
    border-radius: 15px;
    margin-top: 20px;
}

.visits-list h3 {
    color: #2c3e50;
    margin-bottom: 20px;
    font-size: 1.5em;
    border-bottom: 2px solid #667eea;
    padding-bottom: 10px;
}

.visit-item {
    background: white;
    padding: 20px;
    margin-bottom: 15px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    border-left: 4px solid #667eea;
    transition: transform 0.2s ease;
}

.visit-item:hover {
    transform: translateX(5px);
}

.visit-info {
    margin-bottom: 8px;
    font-size: 1.1em;
}

.visit-coords {
    color: #6c757d;
    font-size: 0.9em;
    font-family: 'Courier New', monospace;
}

.loading {
    text-align: center;
    padding: 40px;
    font-size: 1.2em;
    color: #667eea;
}

.error {
    text-align: center;
    padding: 30px;
    background: #ffeaea;
    border-radius: 10px;
    color: #dc3545;
}

.retry-btn {
    background: #667eea;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 15px;
    font-size: 1em;
}

.retry-btn:hover {
    background: #5a67d8;
}

.popup-content {
    min-width: 200px;
    font-family: Arial, sans-serif;
}

.popup-content h4 {
    margin: 0 0 10px 0;
    color: #2c3e50;
    border-bottom: 2px solid #667eea;
    padding-bottom: 5px;
}

.popup-content p {
    margin: 8px 0;
    font-size: 0.9em;
}

@media (max-width: 768px) {
    .visit-map-container {
        padding: 10px;
    }
    
    .header h1 {
        font-size: 2em;
    }
    
    .map-container {
        height: 400px;
    }
}
</style>