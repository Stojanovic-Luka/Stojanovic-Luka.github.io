import java.util.Random;
//Dato un array di 50 milioni di numeri casuali, trovare il valore massimo presente nell'array.
//Requisiti:
//Implementare una versione sequenziale e misurare il tempo di esecuzione con System.currentTimeMillis().
//Implementare una versione parallela dividendo l'array in tanti segmenti quanti sono i core della CPU (Runtime.getRuntime().availableProcessors()).
//Ogni thread calcola il massimo del suo segmento e lo "comunica" a una variabile globale (usando un metodo reportMax sincronizzato) o restituisce il valore al coordinatore.
//Confrontare i tempi e verificare se il calcolo parallelo è effettivamente più veloce.
class ParallelWorker extends Thread {
    private int[] array;
    private int start;
    private int end;
    public ParallelWorker(int[] array, int start, int end) {
        this.array = array;
        this.start = start;
        this.end = end;
    }


    

    @Override    public void run() {
        int localMax = Integer.MIN_VALUE;
        for (int i = start; i < end; i++) {
            if (array[i] > localMax) {
                localMax = array[i];
            }
        }
        
        synchronized (App.class) {
            if (localMax > App.globalMax) {
                App.globalMax = localMax;
            }
        }
    
    }
}



 





public class App {
    public static void main(String[] args) {
        int size = 50_000_000;
        int[] array = new int[size];
        Random rand = new Random();

        for (int i = 0; i < size; i++) {
            array[i] = rand.nextInt();
        }

        
        long startTime = System.currentTimeMillis();
        int maxSequential = findMax(array);
        long endTime = System.currentTimeMillis();
        System.out.println("Massimo (sequenziale): " + maxSequential);
        System.out.println("Tempo (sequenziale): " + (endTime - startTime) + " ms");

        
        int numThreads = Runtime.getRuntime().availableProcessors();
        ParallelWorker[] workers = new ParallelWorker[numThreads];
        
        int segmentSize = size / numThreads;

        startTime = System.currentTimeMillis();
        for (int i = 0; i < numThreads; i++) {
            int start = i * segmentSize;
            int end = (i == numThreads - 1) ? size : start + segmentSize;
            workers[i] = new ParallelWorker(array, start, end);
            workers[i].start();
        }

        for (ParallelWorker worker : workers) {
            try {
                worker.join();
            } catch (InterruptedException e) {
                e.printStackTrace();
            }
        }
        endTime = System.currentTimeMillis();
        System.out.println("Massimo (parallela): " + App.globalMax);
        System.out.println("Tempo (parallela): " + (endTime - startTime) + " ms");
    }

}