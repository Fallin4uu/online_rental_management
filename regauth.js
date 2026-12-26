// The required fields are checked by the browser. This checks that both passwords are the same.
function validation() {
  const { password, password2 } = document.form2;
  if (password.value !== password2.value) {
    alert("The two passwords do not match!");
    return false;
  }
  return true;
}
