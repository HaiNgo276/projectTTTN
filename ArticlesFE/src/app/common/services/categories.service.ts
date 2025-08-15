import { HttpClient } from '@angular/common/http';
import { Injectable } from '@angular/core';
import { Categories } from '../entity/categories';
import { map } from 'rxjs';

@Injectable({
  providedIn: 'root'
})
export class CategoriesService {
  private readonly baseUrl = 'http://127.0.0.1:8000/api/v1/categories';
  constructor(
    private readonly httpClient: HttpClient
  ) { }

  public getCategories() {
  return this.httpClient.get<{data: Categories[]}>(`${this.baseUrl}`).pipe(
    map(response => response.data)
  );
}
}
