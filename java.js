function cancle1(){
    document.getElementById("fi").value=" ";
    document.getElementById("la").value=" ";
    document.getElementById("ad").value=" ";
    document.getElementById("te").value=" ";
    document.getElementById("us").value=" ";
    document.getElementById("pa").value=" ";
}
function cancle2(){
ducument.getElementById("us").value=" ";
document.getElementById("pa").value=" ";
}
function deletevalue(){
    document.getElementById("na").value=" ";
    document.getElementById("ro").value=" ";
    document.getElementById("de").value=" ";
    document.getElementById("c").value=" ";
    document.getElementById("ct").value=" ";
    document.getElementById("fa").value=" ";
}
function calcutate(){
    let cat1 = Number(document.getElementById("c").value);
    let cat2 = Number(document.getElementById("ct").value);
    let fat = Number(document.getElementById("fa").value);
    let total = cat1 + cat2 + fat;
    document.getElementById("total").value = total;
}
function averagecalculate(){
    let total = Number(document.getElementById("total").value);
    let count = 3;
    let average = total / count;
    document.getElementById("average").value = average;
}
function printf(){
    window.print();
}