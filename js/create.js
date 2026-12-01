function resetForm() {
  document.getElementById('student-form').reset();
  document.getElementById('student-id').value = '';
  document.getElementById('save-btn').textContent = 'Add Student';
  document.getElementById('cancel-btn').hidden = true;
}

async function addStudent(student) {
  const result = await apiRequest('create.php', 'POST', student);
  if (!result.success) {
    alert(result.message);
    return;
  }
  resetForm();
  renderTable();
}

document.getElementById('student-form').addEventListener('submit', async (event) => {
  event.preventDefault();
  const id = document.getElementById('student-id').value;
  const student = {
    name: document.getElementById('name').value.trim(),
    course: document.getElementById('course').value.trim(),
    year_level: Number(document.getElementById('year').value),
  };
  if (!student.name || !student.course || student.year_level < 1 || student.year_level > 5) {
    alert('Please fill in all fields. Year level must be 1 to 5.');
    return;
  }
  if (id) {
    await updateStudent(id, student);
  } else {
    await addStudent(student);
  }
});