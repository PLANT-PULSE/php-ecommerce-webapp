document.addEventListener("DOMContentLoaded",()=>{
    const descriptions = document.querySelectorAll(".trunc");
   descriptions.forEach((description)=>{
    let full_text = description.innerHTML;
    
    let truncated_text = full_text.substring(0, 100)+"...";
    description.innerHTML = truncated_text;
    
})
})
