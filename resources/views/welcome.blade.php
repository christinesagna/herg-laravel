<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>To-Do List Avancée</title>

<style>
/* ------------------------- */
/*       STYLE GLOBAL        */
/* ------------------------- */
body {
    font-family: Arial, sans-serif;
    background: #f7f7f7;
    max-width: 700px;
    margin: 40px auto;
    padding: 20px;
}

h1 {
    text-align: center;
}

.container {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

/* Input + bouton */
.input-area {
    display: flex;
    gap: 10px;
}

input {
    flex: 1;
    padding: 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

button {
    padding: 12px 18px;
    border: none;
    background: #007bff;
    color: white;
    border-radius: 6px;
    cursor: pointer;
}

button:hover {
    background: #0056d2;
}

/* ------------------------- */
/*        LISTE TÂCHES       */
/* ------------------------- */

ul {
    margin-top: 20px;
    padding: 0;
}

li {
    list-style: none;
    padding: 12px;
    background: #f2f2f2;
    margin: 10px 0;
    border-radius: 6px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Texte barré si terminé */
.completed {
    text-decoration: line-through;
    opacity: 0.6;
}

/* Boutons dans la ligne */
li button {
    margin-left: 8px;
    padding: 6px 10px;
    font-size: 14px;
}

.btnDelete {
    background: #e63946;
}

.btnDelete:hover {
    background: #b81d27;
}

.btnEdit {
    background: #ffb703;
}

.btnEdit:hover {
    background: #e09b00;
}

.btnDone {
    background: #2a9d8f;
}

.btnDone:hover {
    background: #227568;
}
</style>
</head>
<body>

<h1> Ma To-Do List Avancée</h1>

<div class="container">

    <!-- Champ d'ajout -->
    <div class="input-area">
        <input id="taskInput" type="text" placeholder="Nouvelle tâche…">
        <button onclick="addTask()">Ajouter</button>
    </div>

    <!-- Liste -->
    <ul id="taskList"></ul>
</div>

<script>
/* ==================================================
   ==========  CHARGEMENT DES TÂCHES  ===============
   ================================================== */

function loadTasks() {
    const tasks = JSON.parse(localStorage.getItem("tasks") || "[]");
    const list = document.getElementById("taskList");

    list.innerHTML = ""; // reset affichage

    tasks.forEach((task, i) => {
        const li = document.createElement("li");

        // classe si terminé
        const classDone = task.done ? "completed" : "";

        li.innerHTML = `
            <span class="${classDone}" onclick="toggleDone(${i})">${task.text}</span>

            <span>
                <button class="btnDone" onclick="toggleDone(${i})">✔</button>
                <button class="btnEdit" onclick="editTask(${i})">✎</button>
                <button class="btnDelete" onclick="deleteTask(${i})">🗑</button>
            </span>
        `;

        list.appendChild(li);
    });
}

/* ==================================================
   ==========  AJOUT D’UNE TÂCHE  ====================
   ================================================== */

function addTask() {
    const input = document.getElementById("taskInput");
    const text = input.value.trim();

    if (!text) return alert("Veuillez entrer une tâche.");

    const tasks = JSON.parse(localStorage.getItem("tasks") || "[]");

    tasks.push({ text: text, done: false }); // objet plus complet

    localStorage.setItem("tasks", JSON.stringify(tasks));

    input.value = "";
    loadTasks();
}

/* ==================================================
   ==========  SUPPRESSION D’UNE TÂCHE ===============
   ================================================== */

function deleteTask(index) {
    const tasks = JSON.parse(localStorage.getItem("tasks") || "[]");
    tasks.splice(index, 1);
    localStorage.setItem("tasks", JSON.stringify(tasks));
    loadTasks();
}

/* ==================================================
   ==========  MARQUER COMME TERMINÉ ================
   ================================================== */

function toggleDone(index) {
    const tasks = JSON.parse(localStorage.getItem("tasks") || "[]");

    tasks[index].done = !tasks[index].done;
    localStorage.setItem("tasks", JSON.stringify(tasks));

    loadTasks();
}

/* ==================================================
   ==========  ÉDITER UNE TÂCHE ======================
   ================================================== */

function editTask(index) {
    const tasks = JSON.parse(localStorage.getItem("tasks") || "[]");
    const newText = prompt("Modifier la tâche :", tasks[index].text);

    if (newText && newText.trim() !== "") {
        tasks[index].text = newText.trim();
        localStorage.setItem("tasks", JSON.stringify(tasks));
        loadTasks();
    }
}

/* Charger au démarrage */
loadTasks();
</script>

</body>
</html>
