let map, marker;
const centers = {
    "مركز صحي الأميرة فهدة النباه": [24.0892, 38.0761],
    "مركز صحي الفقعلي": [24.1000, 38.0600],
    "مركز صحي الفرع": [24.0800, 38.0700],
    "مركز صحي البلينية - بدر": [24.1100, 38.0500],
    "مركز صحي تلعة نزا": [24.0700, 38.0900],
    "مركز صحي عدان": [24.0950, 38.0650],
    "مركز صحي المرامية": [24.0850, 38.0750]
};

function openForm(service) {
    document.getElementById("serviceTitle").innerText = service;
    document.getElementById("serviceInput").value = service;
    document.getElementById("requestForm").style.display = "block";
    initMap();
}

function closeForm() {
    document.getElementById("requestForm").style.display = "none";
}

function initMap() {
    if (map) map.remove();
    map = L.map('map').setView([24.0892, 38.0761], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    Object.keys(centers).forEach(name => {
        const [lat, lng] = centers[name];
        L.marker([lat, lng]).addTo(map)
            .bindPopup(name)
            .on('click', () => {
                document.getElementById("selectedCenter").value = name;
                alert("تم اختيار: " + name);
            });
    });
}

function rate(value) {
    fetch('submit_rating.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'rating=' + value
    }).then(() => alert("شكرًا لتقييمك!"));
}