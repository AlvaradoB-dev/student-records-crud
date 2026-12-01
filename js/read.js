// Member 3: Read feature
let students = [];

// Show one message row, e.g. "No records yet"
function showMessage(tbody, text) {
  tbody.replaceChildren();
  const cell = tbody.insertRow().insertCell();
  cell.colSpan = 4;
  cell.textContent = text;
}

function makeButton(label, className, onClick) {
  const button = document.createElement("button");
  button.type = "button";
  button.textContent = label;
  button.className = className;
  button.addEventListener("click", onClick);
  return button;
}

// Defaults to the search box value, so the filter stays after add/edit/delete
async function renderTable(search = document.querySelector("#search").value) {
  const tbody = document.querySelector("#student-table tbody");

  try {
    const result = await apiRequest("read.php?search=" + encodeURIComponent(search.trim()));
    if (!result.success) {
      showMessage(tbody, result.message);
      return;
    }
    students = result.data;
  } catch (error) {
    showMessage(tbody, "Could not load records");
    return;
  }

  if (students.length === 0) {
    showMessage(tbody, "No records yet");
    return;
  }

  tbody.replaceChildren();
  students.forEach((student) => {
    const row = tbody.insertRow();
    // textContent keeps input like <b>Test</b> as plain text
    row.insertCell().textContent = student.name;
    row.insertCell().textContent = student.course;
    row.insertCell().textContent = student.year_level;

    row.insertCell().append(
      makeButton("Edit", "edit-btn", () => startEdit(student.id)),
      makeButton("Delete", "delete-btn", () => deleteStudent(student.id))
    );
  });
}

renderTable(); // load on page open

document.querySelector("#search").addEventListener("input", (event) => {
  renderTable(event.target.value);
});