document.getElementById("reportForm").addEventListener("submit", function(e){
e.preventDefault();

let data = {
phone: document.getElementById("phone").value,
date: document.getElementById("date").value,
message: document.getElementById("message").value
};

let reports = JSON.parse(localStorage.getItem("reports")) || [];

reports.push(data);

localStorage.setItem("reports", JSON.stringify(reports));

alert("✅ Murojaat saqlandi!");

this.reset();
});