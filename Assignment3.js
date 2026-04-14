function gatecalculatemarks(){
    let school =Number(document.getElementById("school").value);
    let mid =Number(document.getElementById("mid").value);
    let final =Number(document.getElementById("final").value);
    return school + mid + final;

}
 function Total(){
    let total = gatecalculatemarks();
    document.getElementById("total").value = total;
 }
 function Average(){
    let average = gatecalculatemarks() / 3;
    document.getElementById("average").value = average;
 }
 function Grade(){
    let total = gatecalculatemarks();
    let grade;
    if(total >= 70 && total <= 100){
        grade = "A";
    } else if(total >= 60 && total < 70){
        grade = "B";
    } else if(total >= 50 && total < 60){
        grade = "C";
    } else {
        grade = "Failed";
    }
    document.getElementById("grade").value = grade;
 }

