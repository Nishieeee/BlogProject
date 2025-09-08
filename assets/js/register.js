const registerForm = document.querySelector(".registerForm");

registerForm.addEventListener("submit", async (e) => {
  e.preventDefault();
  const username = registerForm.querySelector("input[name='username']").value;

  const password = registerForm.querySelector("input[name='password']").value;

  const cofrmPass = registerForm.querySelector(
    "input[name='Cnfrmpassword']"
  ).value;
  const username_error = document.querySelector('#username_error');
  console.log(username_error);
  const pass_error = document.querySelector("#password_error");
  const cnfrm_pass_error = document.querySelector("#confirm_password_error");
  if(username == "") {
    username_error.innerHTML = "Please provide a username.";
  } else if (password.length < 8) {
    pass_error.innerHTML = "password should be 8 characters long";
  } else if (password !== cofrmPass) {
    cnfrm_pass_error.innerHTML = "passwords do not match.";
    pass_error.innerHTML = "passwords do not match.";
  } else {
    const formData = new FormData();
    formData.append("username", username);
    formData.append("password", password);

    const res = await fetch("../api/auth/register.php", {
      method: "POST",
      body: formData,
    });

    e.preventDefault();
    const data = await res.json();

    if (data.success) {
      alert("Register Complete");
      window.location.href = "index.php";
    } else {
      alert("Error:", data.error);
    }
  }
});
