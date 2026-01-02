var map = L.map('map').setView([-8.036454, -35.008621], 12);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 30,
    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(map);

fetch('/api/areas')
    .then(res => res.json())
    .then(areas => {
        areas.forEach(area => {
            const circle = L.circle([area.lat, area.lng], {
                color: '#2EBF85',
                fillColor: '#2EBF85',
                fillOpacity: 0.6,
                radius: 500
            }).addTo(map);

            let popupContent = `<h4>Solicitações (${area.requests.length})</h4><ul>`;

            area.requests.forEach(req => {
                const materiais = req.materials.join(', ');
                const whatsappLink = `https://wa.me/55${req.phone}?text=${encodeURIComponent(
                    `Olá ${req.userName}, vi sua solicitação de descarte no RecicleAkkí.`
                )}`;

                popupContent += `
          <li>
            <strong>${req.userName}</strong><br>
            Resíduos: ${materiais}<br>
            Telefone para contato <a href="${whatsappLink}" target="_blank">${req.phone}</a>
          </li>
        `;
            });

            popupContent += '</ul>';

            circle.bindPopup(popupContent);
        });
    });


fetch("/api/cooperatives")
    .then(res => res.json())
    .then(cooperatives => {
        cooperatives.forEach(coop => {
            const circle = L.circle([coop.lat, coop.lng], {
                color: '#FFD700',
                fillColor: '#FFD700',
                fillOpacity: 0.5,
                radius: 500
            }).addTo(map);

            const popupContent = `
        <h4>${coop.name}</h4>
        <p><strong>Telefone:</strong> ${coop.phone}</p>
        <p><strong>Endereço:</strong> ${coop.street}, ${coop.number} - ${coop.city}</p>
      `;

            circle.bindPopup(popupContent);
        });
    });

fetch('/api/collectors')
    .then(res => res.json())
    .then(collectors => {
        collectors.forEach(collector => {
            const circle = L.circle([collector.lat, collector.lng], {
                color: '#007BFF',
                fillColor: '#007BFF',
                fillOpacity: 0.6,
                radius: 300
            }).addTo(map);

            const popup = `
        <strong>Coletor:</strong> ${collector.name}<br>
        <strong>Telefone:</strong> ${collector.phone}
      `;

            circle.bindPopup(popup);
        });
    }); 
