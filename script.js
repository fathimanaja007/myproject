document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("bagForm");

    if (form) {
        form.addEventListener("submit", function (e) {
            e.preventDefault();

            const imageFile = document.getElementById("image").files[0];
const reader = new FileReader();

reader.onload = function () {
    const bag = {
        name: document.getElementById("name").value,
        contact: document.getElementById("contact").value,
        color: document.getElementById("color").value,
        brand: document.getElementById("brand").value,
        location: document.getElementById("location").value,
        lastLocation: document.getElementById("lastLocation").value,
        date: document.getElementById("date").value,
        description: document.getElementById("description").value,
        image: reader.result
    };

    let bags = JSON.parse(localStorage.getItem("bags")) || [];
    bags.push(bag);
    localStorage.setItem("bags", JSON.stringify(bags));

    alert("Report Submitted!");
    form.reset();
};

reader.readAsDataURL(imageFile);

            let bags = JSON.parse(localStorage.getItem("bags")) || [];
            bags.push(bag);
            localStorage.setItem("bags", JSON.stringify(bags));

            alert("Report Submitted!");
            form.reset();
        });
    }

    displayBags();
});

function displayBags() {
    const bagList = document.getElementById("bagList");
    if (!bagList) return;

    const bags = JSON.parse(localStorage.getItem("bags")) || [];

    bagList.innerHTML = "";

    bags.forEach(bag => {
        bagList.innerHTML += `
    <div class="bag-card">
        <p><strong>Name:</strong> ${bag.name}</p>
        <p><strong>Color:</strong> ${bag.color}</p>
        <p><strong>Brand:</strong> ${bag.brand}</p>
        <p><strong>Location Lost:</strong> ${bag.location}</p>
        <p><strong>Last Seen Location:</strong> ${bag.lastLocation}</p>
        <p><strong>Date:</strong> ${bag.date}</p>
        <p><strong>Description:</strong> ${bag.description}</p>
        <p><strong>Contact:</strong> ${bag.contact}</p>
        <img src="${bag.image}" width="150">
    </div>
`;
                <p><strong>Name:</strong> ${bag.name}</p>
                <p><strong>Color:</strong> ${bag.color}</p>
                <p><strong>Brand:</strong> ${bag.brand}</p>
                <p><strong>Location:</strong> ${bag.location}</p>
                <p><strong>Date:</strong> ${bag.date}</p>
                <p><strong>Description:</strong> ${bag.description}</p>
                <p><strong>Contact:</strong> ${bag.contact}</p>
            </div>
        `;
    });
}