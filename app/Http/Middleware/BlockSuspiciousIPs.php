<?php

//--------------------APPUNTI PUNTO 24 -----------------------------------------------------------------------------------------------------------------------------------------------------------

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Importo le facciate necessarie per usare cache, sessione e log. [web:10][web:19][web:20]
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class BlockSuspiciousIPs
{
    // Abbiamo un middleware che fa i controlli e lavora con la cache.
    // Queste proprietà definiscono la logica di rate limiting per IP.
    
    // Numero massimo di tentativi consentiti prima del blocco.
    protected $maxAttempts = 5;

    // Minuti di "decadimento": dopo questo tempo il contatore dei tentativi viene resettato.
    protected $decayMinutes = 1;

    // Minuti per cui l'IP rimane bloccato una volta superata la soglia di tentativi.
    protected $blockMinutes = 1;

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request  Oggetto richiesta HTTP corrente.
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next  Prossimo middleware / richiesta.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Recupero l'indirizzo IP del client.
        $ip = $request->ip();

        // Qui genero la chiave di cache per questo IP (vedi metodo throttleKey sotto).
        $key = $this->throttleKey($ip);

        // Prima cosa: verifico se l'IP è già marcato come "bloccato" in cache.
        // Se esiste la chiave "<hash_ip>:blocked" significa che l'IP è già stato bannato per un certo tempo.
        if (Cache::has($key . ':blocked')) {
            // Messaggio flash di errore in sessione per l'utente. [web:19]
            Session::flash('errors', "Your IP has been blocked for $this->blockMinutes minute(s) due to too many requests.");

            // Ritorno indietro alla pagina precedente.
            return redirect()->back();
        }

        // Se l'IP NON è bloccato, controllo se esiste già un contatore di tentativi per questa chiave.
        if (Cache::has($key)) {
            // Se la cache ha questa chiave (generata con l'IP),
            // incremento il numero di tentativi (attempts) effettuati da questo IP. [web:8][web:18]
            $attempts = Cache::increment($key);

            // Se i tentativi superano il massimo consentito ($maxAttempts = 5) entro il periodo di decay,
            // allora applico il blocco per l'IP.
            if ($attempts > $this->maxAttempts) {
                // Imposto una chiave "<hash_ip>:blocked" per marcare l'IP come bloccato
                // per $blockMinutes * 60 secondi.
                Cache::put($key . ':blocked', true, $this->blockMinutes * 60);

                // Scrivo un log di warning per fini di auditing / sicurezza. [web:17][web:20]
                Log::warning("IP $ip has been blocked for $this->blockMinutes minute(s) due to too many requests.");

                // Messaggio flash per l'utente sulla sessione.
                Session::flash('errors', "Your IP has been blocked due to too many requests.");

                return redirect()->back();
            }
        } else {
            // Altrimenti, se la chiave non esiste ancora in cache, la creo ora.
            // Imposto il numero di tentativi iniziale a 1 e la durata a $decayMinutes * 60 secondi.
            Cache::put($key, 1, $this->decayMinutes * 60);
        }

        // Se non è stato raggiunto il limite, lascio proseguire la richiesta al prossimo middleware / controller.
        return $next($request);
    }

    /**
     * Genera la chiave di throttling basata sull'IP.
     *
     * La throttleKey viene usata all'inizio in handle e fa una concatenazione di stringhe:
     * prefisso "throttle:" + hash SHA1 dell'IP.
     */
    protected function throttleKey(string $ip): string
    {
        // Restituisco una chiave univoca per l'IP, ad esempio "throttle:ae34f...".
        return 'throttle:' . sha1($ip);
    }
}


//-------------------- FINE APPUNTI PUNTO 24 -----------------------------------------------------------------------------------------------------------------------------------------------------------


// ANDIAMO A REGISTRARE IL MIDLLEWARE IN APP.PHP (BOOTSTRAP) VEDI APPUNTI PUNTO 25