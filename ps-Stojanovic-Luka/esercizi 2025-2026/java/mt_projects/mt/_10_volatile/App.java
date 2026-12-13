package mt._10_volatile;


public class App {
 private static int counter = 0;


 // terminated is cached without volatile
 private static volatile boolean terminated = false;


 public static void main(String[] args) {


   // I need this thread otherwise the main blocks itself inside the while loop.
   Thread t1 = new Thread(new Runnable() {
     @Override
     public void run() {
       // terminated is cached because it is used many times
       while (!terminated) {
         counter++;
       }
     }
   });  
  
   t1.start();
  
   // I need a sleep to increment the counter
   try {
     Thread.sleep(10);
   } catch (InterruptedException e1) {
     e1.printStackTrace();
   }


   // this is changed by the main
   terminated = true;
  
   // join is used to wait the completion of the thread
   try {
     t1.join();
   } catch (InterruptedException e) {
     e.printStackTrace();
   }
  
   System.out.println("Counter = " + counter);
 }
}
