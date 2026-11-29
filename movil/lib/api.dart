import 'dart:convert';
import 'package:http/http.dart' as http;

class ApiFailure implements Exception {
  final String message;
  final int? status;
  ApiFailure(this.message, [this.status]);
  @override
  String toString() => message;
}

class ElevenApi {
  ElevenApi(String baseUrl)
      : baseUrl = baseUrl.trim().replaceAll(RegExp(r'/+$'), '');

  final String baseUrl;
  final http.Client _http = http.Client();
  String? _token;

  bool get authenticated => _token != null;

  Future<Map<String, dynamic>> login(String email, String password) async {
    final data = await request('POST', '/auth/login', body: {
      'email': email.trim(),
      'password': password,
      'device_name': 'Eleven móvil - Android',
    }, authenticate: false);
    final result = Map<String, dynamic>.from(data as Map);
    final token = result['access_token'];
    if (token is! String || token.isEmpty) {
      throw ApiFailure('La API no devolvió una sesión válida.');
    }
    _token = token; // Solo en memoria; no persistimos credenciales del administrador.
    return result;
  }

  Future<void> logout() async {
    try {
      if (_token != null) await request('POST', '/auth/logout');
    } finally {
      _token = null;
    }
  }

  Future<dynamic> request(
    String method,
    String path, {
    Map<String, dynamic>? body,
    bool authenticate = true,
  }) async {
    final uri = Uri.parse('$baseUrl$path');
    final headers = <String, String>{
      'Accept': 'application/json',
      'Content-Type': 'application/json; charset=utf-8',
    };
    if (authenticate && _token != null) {
      headers['Authorization'] = 'Bearer $_token';
    }
    late http.Response response;
    try {
      switch (method.toUpperCase()) {
        case 'GET':
          response = await _http.get(uri, headers: headers).timeout(const Duration(seconds: 15));
          break;
        case 'POST':
          response = await _http.post(uri, headers: headers, body: jsonEncode(body ?? {})).timeout(const Duration(seconds: 15));
          break;
        case 'PUT':
          response = await _http.put(uri, headers: headers, body: jsonEncode(body ?? {})).timeout(const Duration(seconds: 15));
          break;
        case 'DELETE':
          response = await _http.delete(uri, headers: headers).timeout(const Duration(seconds: 15));
          break;
        default:
          throw ApiFailure('Método HTTP no disponible.');
      }
    } catch (error) {
      if (error is ApiFailure) rethrow;
      throw ApiFailure('No se pudo conectar con Laravel. Comprueba la dirección de la API y que el servidor esté activo.');
    }
    if (response.statusCode == 204) return null;
    dynamic decoded;
    try {
      decoded = jsonDecode(utf8.decode(response.bodyBytes));
    } catch (_) {
      throw ApiFailure('La API respondió con un formato inesperado.', response.statusCode);
    }
    if (response.statusCode >= 400) {
      final map = decoded is Map ? decoded : <String, dynamic>{};
      final message = (map['message'] ?? 'Error ${response.statusCode}').toString();
      throw ApiFailure(message, response.statusCode);
    }
    return decoded;
  }

  void close() => _http.close();
}
