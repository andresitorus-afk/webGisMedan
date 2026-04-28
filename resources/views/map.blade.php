<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Interaktif Medan</title>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />

    <style>
        body, html { margin: 0; padding: 0; font-family: sans-serif; }
        #map { height: 100vh; width: 100vw; }
        
        /* Mempercantik tampilan popup */
        .leaflet-popup-content { width: 220px !important; margin: 15px 15px 10px 15px !important; } 
        .popup-img { width: 100%; height: 130px; object-fit: cover; border-radius: 8px; margin-top: 8px; border: 1px solid #ddd; }
        .btn-rute { background: #007bff; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; margin-top: 10px; font-weight: bold;}
        .btn-rute:hover { background: #0056b3; }
        
        /* Desain Ikon Hapus Kecil Mengambang */
        .icon-hapus { 
            position: absolute; 
            top: -15px; 
            left: -15px; /* Posisinya di kiri atas, menyeimbangkan tombol X di kanan atas */
            background: #dc3545; 
            color: white; 
            border: none; 
            border-radius: 50%; 
            width: 30px; 
            height: 30px; 
            font-size: 14px; 
            cursor: pointer; 
            box-shadow: 0 2px 6px rgba(0,0,0,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            z-index: 100;
        }
        .icon-hapus:hover { 
            background: #c82333; 
            transform: scale(1.1); /* Efek membesar sedikit saat disentuh mouse */
        }
    </style>
</head>
<body>

    <div id="map"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

    <script>
        var map = L.map('map').setView([3.5952, 98.6722], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        var routingControl = null;

        fetch('/api/places')
            .then(response => response.json())
            .then(places => {
                places.forEach(function(place) {
                    
                    let lat = parseFloat(place.latitude);
                    let lng = parseFloat(place.longitude);

                    let fotoUrl = place.image ? place.image : 'https://via.placeholder.com/200x130?text=Tanpa+Foto';
                    let alamatTeks = place.address ? place.address : 'Alamat belum dideteksi';
                    let captionTeks = place.caption ? place.caption : 'Tidak ada caption/review.';
                    let ratingVal = place.avg_rating ? place.avg_rating : place.rating; 

                    // Desain Popup: Ditambahkan 'position: relative' agar ikon hapus bisa mengambang
                    var popupContent = `
                        <div style="position: relative; text-align:center; padding-top: 5px;">
                            
                            <button class="icon-hapus" onclick="hapusTitik(${place.id})" title="Hapus Lokasi Ini">🗑️</button>

                            <h3 style="margin:0 0 5px 0; color: #333;">${place.name}</h3>
                            <span style="background: #eee; padding: 3px 8px; border-radius: 10px; color: gray; font-size: 11px;">
                                <b>${place.category}</b>
                            </span><br>
                            
                            <img src="${fotoUrl}" class="popup-img" alt="Foto ${place.name}">
                            
                            <p style="margin: 8px 0 4px 0; font-size: 12px; color: #d35400; text-align: left; line-height: 1.3;">
                                📍 <b>Lokasi:</b> ${alamatTeks}
                            </p>
                            
                            <p style="margin: 4px 0 8px 0; font-size: 13px; font-style: italic; color: #555; text-align: left; line-height: 1.3;">
                                "${captionTeks}"
                            </p>
                            
                            <div style="margin-top: 5px; font-size: 14px;">
                                <b>⭐ ${ratingVal} / 5</b>
                            </div>

                            <button class="btn-rute" onclick="buatRute(${lat}, ${lng})">🗺️ Rute ke Sini</button>
                        </div>
                    `;

                    L.marker([lat, lng])
                     .addTo(map)
                     .bindPopup(popupContent);
                });
            })
            .catch(error => console.error("Gagal mengambil data dari API:", error));

        function buatRute(destLat, destLng) {
            if(routingControl) { 
                map.removeControl(routingControl); 
            }
            
            var userLat = 3.5900; 
            var userLng = 98.6780;

            routingControl = L.Routing.control({
                waypoints: [
                    L.latLng(userLat, userLng),
                    L.latLng(destLat, destLng)
                ],
                routeWhileDragging: true,
                createMarker: function() { return null; } 
            }).addTo(map);
        }

        // Fungsi API Hapus Titik (Sama seperti sebelumnya)
        function hapusTitik(id) {
            if(confirm("Apakah Anda yakin ingin menghapus titik lokasi ini? Data tidak bisa dikembalikan.")) {
                fetch(`/api/places/${id}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json' }
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        alert("Berhasil dihapus!");
                        location.reload(); 
                    } else {
                        alert("Gagal: " + data.message);
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    alert("Terjadi kesalahan jaringan saat menghapus.");
                });
            }
        }
    </script>
</body>
</html>