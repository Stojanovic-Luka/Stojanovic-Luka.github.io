

import java.util.Random;

public class Main {
    public static void main(String[] args) {
        final int N = 1000000;
        int[] arr = new int[N];
        Random random = new Random();
        for(int i = 0; i < N; i++) 
            arr[i] = random.nextInt(10);

        long startTime = System.currentTimeMillis();
        Thread t1 = new Thread(new Runnable() {
            public void run() {
                System.out.println("il numero che cerchiamo è : 5");
                for(int i = 0; i < N/2; i++) {
                    if(arr[i] == 5)
                        System.out.println("Trovato " + arr[i] + " in posizione " + i);
                }
            }        
        });
        try {
            t1.start();
            t1.join();
        } catch(InterruptedException e) {
            e.printStackTrace();
        }
        long endTime = System.currentTimeMillis();
        long elapsedTime = endTime - startTime;
        System.out.println("Tempo impiegato: " + elapsedTime + " ms");
    }
}
