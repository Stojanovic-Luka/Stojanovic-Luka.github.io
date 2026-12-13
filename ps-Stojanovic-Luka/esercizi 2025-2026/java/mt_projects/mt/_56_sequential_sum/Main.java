package mt._56_sequential_sum;
import java.util.Random;

public class Main {

    public static void main(String[] args) {
        final int N = 100000000;
        int[] arr = new int[N];
        int somma = 0;

        Random random = new Random();

        for(int i = 0; i < N; i++)  
            arr[i] = random.nextInt(10);
        
        double inizio = System.currentTimeMillis();

        for(int i = 0; i < N; i++)
            somma += arr[i];

        double fine = System.currentTimeMillis();

        double tempo = fine-inizio;

        System.out.println("tempo: "+tempo);
        System.out.println("somma: "+somma);
    }
}
