function search(arg) {
    var id = arg.getAttribute('id')
    var group= id.split('_').slice(-1)[0] ;
    var value = document.getElementById(id).value

    if (value != "") {
        event.preventDefault();
        $.ajax({
            url: "/crm/search/" +value,
            type: "GET",
            success: function (response) {
                if (response&&response.contact!="") {
                    var contact=response.contact;
                    console.log( "company_name_"+group,document.getElementById("company_name_"+group),contact.company_id);
                    document.getElementById("company_name_"+group).value=contact.company_id;
                    document.getElementById("first_name_"+group).value=contact.first_name;
                    document.getElementById("last_name_"+group).value=contact.last_name;
                    document.getElementById("phone_"+group).value=contact.phone;
                    document.getElementById("email_"+group).value=contact.email;
                    document.getElementById("address_"+group).value=contact.line1;
                    document.getElementById("client_country_id_"+group).value=contact.country_id;
                    document.getElementById("form_"+group).value=contact.id;

                }
            },
        });
    }
}
function checkSame()
{
  if (document.getElementById('Property_right_appraised5').checked)
  {
    document.getElementById("company_name_2").value=document.getElementById("company_name_1").value;
    document.getElementById("first_name_2").value=document.getElementById("first_name_1").value;
    document.getElementById("last_name_2").value=document.getElementById("last_name_1").value;
    document.getElementById("phone_2").value=document.getElementById("phone_1").value;
    document.getElementById("email_2").value=document.getElementById("email_1").value;
    document.getElementById("address_2").value=document.getElementById("address_1").value;
    document.getElementById("applicant_country_id_2").value=document.getElementById("client_country_id_1").value;
    document.getElementById("form_2").value=document.getElementById("form_1").value;
  } else {

  }
}


