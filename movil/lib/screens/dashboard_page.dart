import 'package:flutter/material.dart';
import '../api.dart';
import '../main.dart';
import 'overview_page.dart';
import 'activity_page.dart';
import 'observations_page.dart';

class DashboardPage extends StatefulWidget {
  const DashboardPage({super.key, required this.api, required this.user, required this.onLogout});
  final ElevenApi api;
  final Map<String, dynamic> user;
  final Future<void> Function() onLogout;
  @override
  State<DashboardPage> createState() => _DashboardPageState();
}

class _DashboardPageState extends State<DashboardPage> {
  int index = 0;
  final titles = ['Resumen', 'Actividad', 'Observaciones'];
  late final List<Widget> pages;

  @override
  void initState() {
    super.initState();
    pages = [
      OverviewPage(api: widget.api),
      ActivityPage(api: widget.api),
      ObservationsPage(api: widget.api),
    ];
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
        Text(titles[index], style: const TextStyle(fontWeight: FontWeight.w800)),
        Text('Eleven · ${widget.user['nombre'] ?? 'Administrador'}',
          style: const TextStyle(fontSize: 12, color: Colors.white70)),
      ]), actions: [IconButton(onPressed: widget.onLogout,
        tooltip: 'Cerrar sesión', icon: const Icon(Icons.logout))]),
      body: IndexedStack(index: index, children: pages),
      bottomNavigationBar: NavigationBar(
        selectedIndex: index,
        indicatorColor: gold.withOpacity(0.24),
        onDestinationSelected: (value) => setState(() => index = value),
        destinations: const [
          NavigationDestination(icon: Icon(Icons.dashboard_outlined), selectedIcon: Icon(Icons.dashboard), label: 'Resumen'),
          NavigationDestination(icon: Icon(Icons.history_outlined), selectedIcon: Icon(Icons.history), label: 'Actividad'),
          NavigationDestination(icon: Icon(Icons.edit_note_outlined), selectedIcon: Icon(Icons.edit_note), label: 'Notas'),
        ],
      ),
    );
  }
}
