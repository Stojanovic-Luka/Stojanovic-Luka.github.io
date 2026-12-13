package Somma_due_thread;
import java.util.Random;
public class Main {
    public static int somma = 0;
    public static void main(String[] args) {
        final int N = 100000000;
        int[] arr = new int[N];
        Random random = new Random();
        for(int i = 0; i < N; i++) 
            arr[i] = random.nextInt(10);

        Thread t1 = new Thread(new Runnable() {
            public void run() {
                for(int i = 0; i < N/2; i++)
                    somma += arr[i];
            }        
        });

        Thread t2 = new Thread(new Runnable() {
            public void run() {
                for(int i = N/2; i < N; i++)
                    somma += arr[i];
            }
        });
        double inizio = System.currentTimeMillis();
        t1.start();
        t2.start();
        try {
            t1.join();
            t2.join();
        } catch(InterruptedException e) {
            e.printStackTrace();
        }
        double fine = System.currentTimeMillis();
        double tempo = fine-inizio;
        System.out.println(somma);
        System.out.println((int)tempo+" ms");
    }
}
