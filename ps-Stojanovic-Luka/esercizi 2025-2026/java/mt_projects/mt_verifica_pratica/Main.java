
package mt_verifica_pratica;

public class Main {
    public static void main(String[] args) {
        System.out.println("Numero di core del processore: " + Runtime.getRuntime().availableProcessors());
    
        int DIM = 1000;
        int[] array = new int[DIM];
        int NMAX = 100;
        java.util.Random random = new java.util.Random();
        for (int i = 0; i < DIM; i++) {
            array[i] = random.nextInt(NMAX);
        }
        int numeroEstratto = random.nextInt(NMAX);
        System.out.println("Numero estratto: " + numeroEstratto);
        long startTime = System.currentTimeMillis();
        int maggiori = 0, minori = 0, uguali = 0;
        for (int i = 0; i < DIM; i++) {
            if (array[i] > numeroEstratto) {
                maggiori++;
            } else if (array[i] < numeroEstratto) {
                minori++;
            } else {
                uguali++;
            }
        }
        long endTime = System.currentTimeMillis();
        System.out.println("Maggiori: " + maggiori);
        System.out.println("Minori: " + minori);
        System.out.println("Uguali: " + uguali);
        System.out.println("Tempo impiegato: " + (endTime - startTime) + " ms");

            startTime = System.currentTimeMillis();
        int numThreads = Runtime.getRuntime().availableProcessors();
        Thread[] threads = new Thread[numThreads];
        int[] maggioriThread = new int[numThreads];
        int[] minoriThread = new int[numThreads];
        int[] ugualiThread = new int[numThreads];
        for (int i = 0; i < numThreads; i++) {
            final int threadIndex = i;
            threads[i] = new Thread(() -> {
                int start = threadIndex * (DIM / numThreads);
                int end = (threadIndex + 1) * (DIM / numThreads);
                for (int j = start; j < end; j++) {
                    if (array[j] > numeroEstratto) {
                        maggioriThread[threadIndex]++;
                    } else if (array[j] < numeroEstratto) {
                        minoriThread[threadIndex]++;
                    } else {
                        ugualiThread[threadIndex]++;
                    }
                }
            });
            threads[i].start();
        }
        for (int i = 0; i < numThreads; i++) {
            try {
                threads[i].join();
            } catch (InterruptedException e) {
                e.printStackTrace();
            }
        }
        int maggioriParallelo = 0, minoriParallelo = 0, ugualiParallelo = 0;
        for (int i = 0; i < numThreads; i++) {
            maggioriParallelo += maggioriThread[i];
            minoriParallelo += minoriThread[i];
            ugualiParallelo += ugualiThread[i];
        }
        long endTimeParallelo = System.currentTimeMillis();
        System.out.println("Maggiori (parallelo): " + maggioriParallelo);
        System.out.println("Minori (parallelo): " + minoriParallelo);
        System.out.println("Uguali (parallelo): " + ugualiParallelo);
        System.out.println("Tempo impiegato (parallelo): " + (endTimeParallelo - startTime) + " ms");


    }

}
