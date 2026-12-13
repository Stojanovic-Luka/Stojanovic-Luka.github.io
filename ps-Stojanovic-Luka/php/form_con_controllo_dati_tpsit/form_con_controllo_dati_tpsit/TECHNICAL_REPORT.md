# TECNICAL REPORT

## ANALISI DEL PROBLEMA

**OBBIETTIVO:** Realizzare un form di registrazione in cui inserire i propri dati anagrafici dal lato server

**REQUISITI FUNZIONALI:** L'utente deve poter inserire i propri dati,inviarli e in seguito se non sono corretti sbloccare i campi in formato read only e rendere modificabili i dati attraverso il tasto sblocco

**REQUISITI NON FUNZIONALI:** I dati dell'utente devono essere controllati e convertire i caratteri speciali riservati dell'HTML nelle rispettive entità HTML   


## Progettazione Architetture

```mermaid
flowchart LR
    A[Client] --> B[Inserisce le informazioni]
    B -->|Invio dati al server per validazione e controllo| C(Server)
    C --> D[Processo di controllo e validazione dati]
    D --> E[Visualizzazione del form compilato]
```

## Scelte tecnologiche




**Perche queste tecnologie:**  il PHP è stato scelto per la gestione dei processi dei dati mentre il javascript è stato usato per la programmazione del bottone di sblocco dati in quanto il linguaggio è noto per le numerose librerie e la capacita di migliorare l'interattivita  della pagina

**Protocolli di comunicazione:** 


## Implementazione e Deployment
**Dettagli Tecnici Rilevati:** 

**Topologia di rete:** apache usa le porte 80 e 443

## Test e collaudo

**Casi di test:** i dati vengono inseriti,vengono processati e rimandati correttamente,con il pulsante di sblocco funzionante


