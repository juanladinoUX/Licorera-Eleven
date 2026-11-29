import 'package:flutter/material.dart';
import 'api.dart';
import 'screens/login_page.dart';
import 'screens/dashboard_page.dart';

const wine = Color(0xFF542C3D);
const gold = Color(0xFFC39A53);
const ink = Color(0xFF241A20);

void main() {
  WidgetsFlutterBinding.ensureInitialized();
  runApp(const ElevenApp());
}

class ElevenApp extends StatefulWidget {
  const ElevenApp({super.key});
  @override
  State<ElevenApp> createState() => _ElevenAppState();
}

class _ElevenAppState extends State<ElevenApp> {
  ElevenApi? api;
  Map<String, dynamic>? user;

  @override
  void dispose() {
    api?.close();
    super.dispose();
  }

  void loggedIn(ElevenApi client, Map<String, dynamic> response) {
    api?.close();
    setState(() {
      api = client;
      user = Map<String, dynamic>.from(response['user'] as Map);
    });
  }

  Future<void> loggedOut() async {
    final old = api;
    try {
      await old?.logout();
    } catch (_) {
      // El token deja de usarse localmente, incluso sin conexión.
    } finally {
      if (mounted) setState(() { api = null; user = null; });
      old?.close();
    }
  }

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      debugShowCheckedModeBanner: false,
      title: 'Eleven | Panel Móvil',
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(seedColor: wine, primary: wine, secondary: gold),
        scaffoldBackgroundColor: const Color(0xFFFAF7F6),
        useMaterial3: true,
        appBarTheme: const AppBarTheme(backgroundColor: wine, foregroundColor: Colors.white),
        cardTheme: CardThemeData(color: Colors.white, elevation: 0,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(18),
            side: const BorderSide(color: Color(0xFFECE4E7)))),
        inputDecorationTheme: InputDecorationTheme(
          filled: true, fillColor: Colors.white,
          border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
        ),
      ),
      home: api == null || user == null
          ? LoginPage(onLoggedIn: loggedIn)
          : DashboardPage(api: api!, user: user!, onLogout: loggedOut),
    );
  }
}
