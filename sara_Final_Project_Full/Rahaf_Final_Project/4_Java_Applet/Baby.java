package baby;

// LIBRARY: ready-made Java code used in this program
import java.applet.Applet;   // base class for applets
import java.awt.*;           // colours, fonts and drawing
import java.time.LocalDate;  // dates
import javax.swing.*;        // timer and window

public class Baby extends Applet {

    int x = 0; // position of the moving message
    LocalDate end = LocalDate.of(2026, 12, 27).plusMonths(1); // offer lasts one month

    public void init() {
        setBackground(new Color(255, 209, 220)); // baby pink
        // ANIMATION: move the message every 30 milliseconds
        new Timer(30, e -> { x = (x + 4) % getWidth(); repaint(0, 25, getWidth(), 35); }).start();
    }

    public void paint(Graphics g) {
        g.setColor(new Color(199, 21, 133)); // dark pink
        g.setFont(new Font("Arial", Font.BOLD, 20));
        // MESSAGE: show the offer until the month is over
        String text = "Application closing soon! Discount for 1 month only";
        if (!LocalDate.now().isBefore(end)) text = "Applications Closed";
        g.drawString(text, x, 50);
        g.drawString("Offer ends: " + end, 20, 100);
    }

    // Open the applet in a window
    public static void main(String[] args) {
        Baby applet = new Baby();
        JFrame window = new JFrame("Training Centre");
        window.add(applet);
        window.setSize(900, 200);
        window.setVisible(true);
        applet.init();
    }
}
