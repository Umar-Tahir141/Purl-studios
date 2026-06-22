    // =============================
// OTP RESEND TIMER
// =============================

document.addEventListener("DOMContentLoaded", function () {

    const timerElement = document.getElementById("otp-timer");
    const countdownText = document.getElementById("otp-countdown");
    const resendButton = document.getElementById("resend-otp-btn");


    if (!timerElement || !resendButton) {
        return;
    }


    let seconds = 60;


    function startTimer(){

        seconds = 60;

        countdownText.style.display = "inline";
        resendButton.style.display = "none";


        let timer = setInterval(function(){

            seconds--;

            timerElement.textContent = seconds;


            if(seconds <= 0){

                clearInterval(timer);

                countdownText.style.display = "none";
                resendButton.style.display = "inline-block";

            }


        },1000);

    }


    startTimer();



    resendButton.addEventListener("click", async function(){


        resendButton.disabled = true;
        resendButton.textContent = "Sending...";


        try {

            const response = await fetch("{{ route('resend.otp') }}", {

                method:"POST",

                headers:{
                    "X-CSRF-TOKEN":
                    document.querySelector('meta[name="csrf-token"]').content,

                    "Accept":"application/json"
                }

            });


            if(response.ok){

                alert("New OTP sent successfully.");

                resendButton.disabled = false;
                resendButton.textContent="Resend OTP";

                startTimer();

            }
            else{

                throw new Error();

            }


        } catch(error){

            alert("Failed to resend OTP.");

            resendButton.disabled=false;
            resendButton.textContent="Resend OTP";

        }


    });


});