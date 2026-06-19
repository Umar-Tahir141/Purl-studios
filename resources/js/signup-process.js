// ONBOARDING DATA

const onboardingData = {
    situation: null,
    volume: null,
    designLevel: null,
    usedLabwear: null
};


// ALL STEPS

const firstStep = document.getElementById("1st-step");

const steps = [
    document.getElementById("sec-step"),
    document.getElementById("thr-step"),
    document.getElementById("four-step"),
    document.getElementById("fif-step")
];


let currentStep = 0;


// FIRST STEP NEXT BUTTON

const firstNextBtn = firstStep.querySelector(".next-btn");


firstNextBtn.addEventListener("click", function(e){

    e.preventDefault();

    // hide first step
    firstStep.style.display = "none";


    // show second step
    steps[0].style.display = "block";


    currentStep = 0;

    updateProgress();

});



// SHOW STEP FUNCTION

function showStep(index){

    steps.forEach(step=>{
        step.style.display = "none";
    });


    steps[index].style.display = "block";


    currentStep = index;


    updateProgress();

}



// NEXT BUTTONS AFTER FIRST STEP

document.querySelectorAll(".next-btn")
.forEach(btn=>{


    btn.addEventListener("click", function(e){


        // prevent form submit
        e.preventDefault();



        // ignore first step button
        if(btn === firstNextBtn){
            return;
        }



        if(currentStep < steps.length - 1){

            showStep(currentStep + 1);

        }


    });


});



// PREVIOUS BUTTONS

document.querySelectorAll(".prev-btn")
.forEach(btn=>{


    btn.addEventListener("click", function(){


        if(currentStep > 0){

            showStep(currentStep - 1);


        }else{


            steps[0].style.display="none";

            firstStep.style.display="block";

        }


    });


});




// PROGRESS BAR

function updateProgress(){


    const percentage =
    ((currentStep + 1) / steps.length) * 100;


    document.querySelectorAll(".progress-bar")
    .forEach(bar=>{

        bar.style.width = percentage + "%";

    });


}



// OPTION SELECTION

document.querySelectorAll(".option-card")
.forEach(card=>{


    card.addEventListener("click",function(){


        const parent=this.parentElement;


        parent.querySelectorAll(".option-card")
        .forEach(option=>{

            option.classList.remove("active-option");

        });


        this.classList.add("active-option");



        switch(parent.id){


            case "sec-step":

                onboardingData.situation=this.dataset.value;

            break;



            case "thr-step":

                onboardingData.volume=this.dataset.value;

            break;



            case "four-step":

                onboardingData.designLevel=this.dataset.value;

            break;



            case "fif-step":

                onboardingData.usedLabwear=this.dataset.value;

            break;


        }


        console.log(onboardingData);


    });


});




// FINAL SUBMIT

const finalSubmit =
document.querySelector('#fif-step input[type="submit"]');


if(finalSubmit){

    finalSubmit.addEventListener("click",function(e){

        e.preventDefault();


        console.log("FINAL DATA");
        console.log(onboardingData);


        document.querySelector("form.signup").submit();


    });

}