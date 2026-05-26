const pcs = [
    { id: 11, name: 'School PC', cpu: 'Intel i3', ram: '4GB', price: 300, status: 'For Sale' },
    { id: 12, name: 'Workstation', cpu: 'Xeon', ram: '128GB', price: 5000, status: 'Repairing' },
    { id: 13, name: 'Compact Build', cpu: 'Ryzen 5', ram: '16GB', price: 900, status: 'For Sale' },
    { id: 14, name: 'Gaming Lite', cpu: 'Intel i5', ram: '16GB', price: 1000, status: 'Sold' },
    { id: 15, name: 'Render PC', cpu: 'Ryzen 9', ram: '64GB', price: 3500, status: 'Repairing' },
    { id: 16, name: 'Office Basic', cpu: 'Intel i3', ram: '8GB', price: 450, status: 'For Sale' },
    { id: 17, name: 'Ultra Gaming', cpu: 'Intel i9', ram: '64GB', price: 4200, status: 'For Sale' },
    { id: 18, name: 'Editing PC', cpu: 'Ryzen 7', ram: '32GB', price: 2100, status: 'Repairing' },
    { id: 19, name: 'Student PC', cpu: 'Intel i5', ram: '8GB', price: 650, status: 'For Sale' },
    { id: 20, name: 'Power PC', cpu: 'Ryzen 9', ram: '128GB', price: 6000, status: 'Sold' }
];

const pcList = document.getElementById('pcList');
const addBtn = document.getElementById('addBtn');

function displayPCs() {
    pcList.innerHTML = '';

    pcs.forEach(pc => {
        const card = document.createElement('div');
        card.className = 'pc-card';

        card.innerHTML = `
            <div class="pc-info">
                <h3>${pc.name}</h3>
                <p><strong>CPU:</strong> ${pc.cpu}</p>
                <p><strong>RAM:</strong> ${pc.ram}</p>
                <p><strong>Price:</strong> $${pc.price}</p>
                <p class="status"><strong>Status:</strong> ${pc.status}</p>
            </div>

            <button class="remove-btn" onclick="removePC(${pc.id})">
                Remove
            </button>
        `;

        pcList.appendChild(card);
    });
}

function removePC(id) {
    const index = pcs.findIndex(pc => pc.id === id);

    if (index !== -1) {
        pcs.splice(index, 1);
        displayPCs();
    }
}

addBtn.addEventListener('click', () => {
    const name = document.getElementById('pcName').value;
    const cpu = document.getElementById('pcCpu').value;
    const ram = document.getElementById('pcRam').value;
    const price = document.getElementById('pcPrice').value;
    const status = document.getElementById('pcStatus').value;

    if (!name || !cpu || !ram || !price) {
        alert('Fill all fields');
        return;
    }

    const newPC = {
        id: Date.now(),
        name,
        cpu,
        ram,
        price,
        status
    };

    pcs.push(newPC);

    displayPCs();

    document.getElementById('pcName').value = '';
    document.getElementById('pcCpu').value = '';
    document.getElementById('pcRam').value = '';
    document.getElementById('pcPrice').value = '';
});

displayPCs();

/*
====================================
FUTURE XAMPP + MYSQL CONNECTION
====================================

Example MySQL table:

CREATE TABLE pcs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    cpu VARCHAR(255),
    ram VARCHAR(100),
    price DECIMAL(10,2),
    status VARCHAR(100)
);

Later you can use PHP:

fetch('get_pcs.php')
    .then(response => response.json())
    .then(data => {
        console.log(data);
    });

*/