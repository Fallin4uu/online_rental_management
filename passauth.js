function validation() {
  const { username_email, password } = document.form1;
  if (username_email.value.trim() === "" || password.value === "") {
    alert("Enter your username or email, and your password!");
    return false;
  }
  return true;
}
