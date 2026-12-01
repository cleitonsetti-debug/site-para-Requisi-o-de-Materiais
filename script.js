function confirmarExclusao{  
    return confirm("tem certeza que você deja excluir este aluno?")
}    
document.getElementById("formmateriais").addEventListener("submit", function(evento){
     var numero_requisicao = document.getElementById("numero_requisicao").value;

    if(numero_requisicao.trim().length < 3){
        alert("o numero da requisicao precisa ver pelo menos 3 letras");
        evento.preventDefault();
    }
})

