let inputs = document.querySelectorAll(".form-control");
const medecin=document.getElementById("medecin");
const patient=document.getElementById("patient");
const pharmacien=document.getElementById("pharmacien");
const labels = document.querySelectorAll(".gridc label");
const rr=document.getElementById("rendez-vous");

function verifiertelephone(){
let phone = inputs[3].value.trim();
let phoneRegex = /^[0-9]{8}$/;

    if (phone && !phoneRegex.test(phone)){
      alert("Invalid! Numéro de téléphone doit être composè de 8 chiffres !");
      return false;
    }
    return true;

}

function verifierchamps(){
  let nom = inputs[0].value.trim();
let prenom = inputs[1].value.trim();
let phone = inputs[3].value.trim();
let adr = inputs[4].value.trim();
let mdp = inputs[2].value.trim();
  if((patient.checked)&&(!nom||!prenom||!phone||!adr||!mdp)){
    alert("Il faut remplir toutes les cases!");
    return false;
}

if((medecin.checked||pharmacien.checked)&&(!nom||!prenom||!mdp)){
    alert("Il faut remplir toutes les cases!");
    return false;
}
const confirm=document.getElementById("confirmPasswordSwitch")
if(!confirmPasswordSwitch.checked){
     alert("Veuillez-vous confirmer votre mot de passe!");
    return false;
}

return true;
}

function updateFields() {
  if (medecin.checked || pharmacien.checked) {
    inputs[4].style.display = "none";
    inputs[3].style.display = "none";
    labels[4].style.display = "none";
    labels[3].style.display = "none";
    rr.style.display = "none";
  } else {
    inputs[4].style.display = "";
    inputs[3].style.display = "";
    labels[4].style.display = "";
    labels[3].style.display = "";
    rr.style.display = "";
  }
}


const radios = document.querySelectorAll('input[name="userRole"]');
radios.forEach(radio => {
  radio.addEventListener("change", updateFields);
});


updateFields();
