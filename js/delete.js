// TODO: Member 5 - Delete feature.

async function deleteStudent(id) {
  if (!confirm("Delete this student?")) return;

  try {
    const result = await apiRequest("delete.php", "DELETE", { id });

    if (!result.success) {
      alert(result.message || "Could not delete the student.");
      return;
    }

    renderTable(); // defined by Member 3 in js/read.js
  } catch (error) {
    alert("Could not reach the server. Please try again.");
    console.error(error);
  }
}